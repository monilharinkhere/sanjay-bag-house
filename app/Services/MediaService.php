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
        'image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml',
        'video/mp4', 'video/webm', 'application/pdf',
    ];

    public function upload(UploadedFile $file, ?int $folderId = null, ?string $altText = null, bool $isDemo = false): MediaFile
    {
        $mime = $file->getMimeType() ?: $file->getClientMimeType();
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');

        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'asset';
        $uniqueName = $safeBase.'-'.Str::lower(Str::random(6)).'.'.$ext;
        $dir = 'media/'.now()->format('Y/m');
        $storedPath = $file->storeAs($dir, $uniqueName, 'public');

        $fullDiskPath = Storage::disk('public')->path($storedPath);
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

        return ProductImage::where('media_file_id', $media->id)->orWhereIn('path', [$url, $rel])->count()
            + Product::whereIn('featured_image', [$url, $rel])->count()
            + Category::whereIn('image_path', [$url, $rel])->orWhereIn('banner_path', [$url, $rel])->count()
            + Collection::whereIn('image_path', [$url, $rel])->orWhereIn('banner_path', [$url, $rel])->count()
            + CmsPage::whereIn('featured_image', [$url, $rel])->count()
            + BlogPost::whereIn('featured_image', [$url, $rel])->count();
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
