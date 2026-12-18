<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Collection;
use App\Models\MediaFile;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public const ALLOWED_MIMES = [
        'image/jpeg', 'image/jpg', 'image/pjpeg',
        'image/png', 'image/x-png',
        'image/webp', 'image/avif', 'image/gif', 'image/svg+xml',
        'video/mp4', 'video/webm',
        'application/pdf', 'application/x-pdf', 'application/acrobat', 'applications/vnd.pdf',
    ];

    public const MIME_TO_SAFE_EXT = [
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png' => 'png',
        'image/x-png' => 'png',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
        'image/x-icon' => 'ico',
        'image/vnd.microsoft.icon' => 'ico',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'application/pdf' => 'pdf',
        'application/x-pdf' => 'pdf',
        'application/acrobat' => 'pdf',
        'applications/vnd.pdf' => 'pdf',
    ];

    public static function sanitizeSvgContent(string $svg): string
    {
        // Strip <script>, <foreignObject>, <iframe>, <object>, <embed>, on* event handlers, and javascript:/data:text/html URIs
        $clean = preg_replace('#<(script|foreignObject|iframe|object|embed)\b[^>]*>.*?</\1>#is', '', $svg) ?? '';
        $clean = preg_replace('#<(script|foreignObject|iframe|object|embed)\b[^>]*/?>#is', '', $clean) ?? '';
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/(?:xlink:href|href|src)\s*=\s*(?:"\s*(?:javascript|vbscript|data:text\/html)[^"]*"|\'\s*(?:javascript|vbscript|data:text\/html)[^\']*\')/i', '', $clean) ?? '';

        return $clean;
    }

    public function upload(UploadedFile $file, ?int $folderId = null, ?string $altText = null, bool $isDemo = false): MediaFile
    {
        if (! $file->isValid()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => 'Upload failed (PHP error code '.$file->getError().'): file may exceed server upload_max_filesize or post_max_size.',
            ]);
        }

        $clientExt = strtolower((string) $file->getClientOriginalExtension());
        $mime = strtolower((string) ($file->getMimeType() ?: $file->getClientMimeType()));

        // Normalize PDFs whose server finfo reports application/octet-stream or x-pdf while starting with %PDF-
        if ($clientExt === 'pdf' || in_array($mime, ['application/x-pdf', 'application/acrobat', 'applications/vnd.pdf'], true)) {
            $realPath = $file->getRealPath();
            $magic = ($realPath && is_readable($realPath)) ? (string) @file_get_contents($realPath, false, null, 0, 5) : '';
            if (str_starts_with($magic, '%PDF-') || $mime === 'application/pdf') {
                $mime = 'application/pdf';
            }
        }

        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => "Unsupported or unsafe file MIME type ({$mime}). Allowed: JPG, PNG, WebP, AVIF, GIF, SVG, MP4, WebM, PDF.",
            ]);
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg', 'mp4', 'webm', 'pdf'];
        $ext = self::MIME_TO_SAFE_EXT[$mime] ?? (in_array($clientExt, $allowedExts, true) ? $clientExt : 'bin');
        if ($ext === 'bin') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => 'Executable or unrecognized file extensions are prohibited.',
            ]);
        }

        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'asset';
        $uniqueName = $safeBase.'-'.Str::lower(Str::random(6)).'.'.$ext;
        $dir = 'media/'.now()->format('Y/m');
        $storedPath = $file->storeAs($dir, $uniqueName, 'public');

        $fullDiskPath = Storage::disk('public')->path($storedPath);
        if ($ext === 'svg' && is_file($fullDiskPath)) {
            file_put_contents($fullDiskPath, self::sanitizeSvgContent((string) file_get_contents($fullDiskPath)));
        }
        $width = null;
        $height = null;
        $webpPath = null;
        $thumbPath = null;

        $fileType = str_starts_with((string) $mime, 'video/')
            ? 'video'
            : (str_starts_with((string) $mime, 'image/') ? 'image' : 'document');

        if ($fileType === 'image' && $mime !== 'image/svg+xml' && function_exists('imagecreatefromstring')) {
            [$width, $height, $webpPath, $thumbPath] = $this->processRasterImage($fullDiskPath, $dir, $safeBase);
        }

        return MediaFile::create([
            'folder_id' => $folderId,
            'original_name' => $file->getClientOriginalName(),
            'file_name' => $uniqueName,
            'disk' => 'public',
            'path' => $storedPath,
            'webp_path' => $webpPath,
            'thumbnail_path' => $thumbPath,
            'mime_type' => $mime ?: 'application/octet-stream',
            'file_type' => $fileType,
            'size_bytes' => (int) (Storage::disk('public')->exists($storedPath) ? Storage::disk('public')->size($storedPath) : $file->getSize()),
            'width' => $width,
            'height' => $height,
            'alt_text' => $altText ?: Str::headline($safeBase),
            'title' => Str::headline($safeBase),
            'uploaded_by' => Auth::id(),
            'is_demo' => $isDemo,
        ]);
    }

    public function usageCount(MediaFile $media): int
    {
        $url = $media->url();
        $rel = $media->path;
        $legacyUrl = '/storage/'.ltrim($rel, '/');
        $candidates = array_values(array_unique([$url, $legacyUrl, $rel]));

        return ProductImage::where('media_file_id', $media->id)->orWhereIn('path', $candidates)->count()
            + Product::whereIn('featured_image', $candidates)->count()
            + Category::whereIn('image_path', $candidates)->orWhereIn('banner_path', $candidates)->count()
            + Collection::whereIn('image_path', $candidates)->orWhereIn('banner_path', $candidates)->count()
            + CmsPage::whereIn('featured_image', $candidates)->count()
            + BlogPost::whereIn('featured_image', $candidates)->count();
    }

    public function delete(MediaFile $media, bool $force = false): bool
    {
        if (! $force && $this->usageCount($media) > 0) {
            return false;
        }

        foreach ([$media->path, $media->webp_path, $media->thumbnail_path] as $p) {
            if ($p && Storage::disk($media->disk)->exists($p)) {
                Storage::disk($media->disk)->delete($p);
            }
        }

        return (bool) $media->delete();
    }

    private function processRasterImage(string $fullPath, string $dir, string $safeBase): array
    {
        $raw = @file_get_contents($fullPath);
        if (! $raw) {
            return [null, null, null, null];
        }

        $img = @imagecreatefromstring($raw);
        if (! $img) {
            return [null, null, null, null];
        }

        $origW = imagesx($img);
        $origH = imagesy($img);

        // Resize main image if larger than 1800px while preserving aspect ratio
        if ($origW > 1800 || $origH > 1800) {
            $ratio = min(1800 / $origW, 1800 / $origH);
            $newW = max(1, (int) round($origW * $ratio));
            $newH = max(1, (int) round($origH * $ratio));
            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);
            $img = $resized;
            $origW = $newW;
            $origH = $newH;
        }

        $webpRel = null;
        if (function_exists('imagewebp')) {
            $webpRel = $dir.'/'.$safeBase.'-'.Str::lower(Str::random(5)).'.webp';
            $webpAbs = Storage::disk('public')->path($webpRel);
            @mkdir(dirname($webpAbs), 0775, true);
            imagepalettetotruecolor($img);
            imagesavealpha($img, true);
            @imagewebp($img, $webpAbs, 84);
        }

        // Generate 480px thumbnail
        $thumbRel = null;
        if ($origW > 480) {
            $tRatio = 480 / $origW;
            $tW = 480;
            $tH = max(1, (int) round($origH * $tRatio));
            $thumb = imagecreatetruecolor($tW, $tH);
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagecopyresampled($thumb, $img, 0, 0, 0, 0, $tW, $tH, $origW, $origH);
            $thumbRel = $dir.'/thumbs/'.$safeBase.'-'.Str::lower(Str::random(5)).'.webp';
            $thumbAbs = Storage::disk('public')->path($thumbRel);
            @mkdir(dirname($thumbAbs), 0775, true);
            if (function_exists('imagewebp')) {
                imagepalettetotruecolor($thumb);
                @imagewebp($thumb, $thumbAbs, 80);
            } else {
                $thumbRel = str_replace('.webp', '.jpg', $thumbRel);
                @imagejpeg($thumb, Storage::disk('public')->path($thumbRel), 82);
            }
            imagedestroy($thumb);
        }

        imagedestroy($img);

        return [$origW, $origH, $webpRel, $thumbRel];
    }
}
