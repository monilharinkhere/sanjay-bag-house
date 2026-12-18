<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Symlink-Independent Public Storage Asset Delivery Controller.
 *
 * Guarantees uploaded images, PDFs, branding logos, and product videos always load
 * with proper MIME types, Range streaming, and inline PDF headers — even on shared
 * hosting providers (Hostinger, cPanel, Plesk) where `public/storage` symlinks are
 * disabled, broken after ZIP extraction, or blocked by web server rules.
 */
class PublicStorageController extends Controller
{
    private const EXT_MIME_MAP = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'pdf' => 'application/pdf',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];

    public function show(Request $request, string $path): BinaryFileResponse
    {
        $cleanPath = ltrim(str_replace('\\', '/', rawurldecode($path)), '/');

        if (
            $cleanPath === ''
            || str_contains($cleanPath, "\0")
            || str_contains($cleanPath, '..')
            || preg_match('#(^|/)\.#', $cleanPath)
        ) {
            abort(404);
        }

        $rootDir = storage_path('app/public');
        $realRoot = realpath($rootDir);
        if ($realRoot === false) {
            abort(404);
        }

        $candidate = $realRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
        $realFile = realpath($candidate);

        if (
            $realFile === false
            || ! is_file($realFile)
            || ! is_readable($realFile)
            || ! str_starts_with($realFile, $realRoot.DIRECTORY_SEPARATOR)
        ) {
            abort(404);
        }

        $ext = strtolower(pathinfo($realFile, PATHINFO_EXTENSION));
        if (! isset(self::EXT_MIME_MAP[$ext])) {
            abort(404);
        }

        $mime = self::EXT_MIME_MAP[$ext];
        $safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($realFile)) ?: 'asset.'.$ext;

        $headers = [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($request->boolean('download')) {
            $headers['Content-Disposition'] = 'attachment; filename="'.$safeFilename.'"';
        } else {
            $headers['Content-Disposition'] = 'inline; filename="'.$safeFilename.'"';
        }

        $response = response()->file($realFile, $headers);
        $response->setAutoEtag();
        $response->setAutoLastModified();
        $response->isNotModified($request);

        return $response;
    }
}
