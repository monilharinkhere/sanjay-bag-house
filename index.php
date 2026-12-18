<?php

declare(strict_types=1);

/**
 * Zero-Configuration Root Entrypoint.
 * Supports direct root extraction (Hostinger public_html, Nginx root, or `php -S localhost:8000` without `-t public`).
 */
if (PHP_SAPI === 'cli-server') {
    $uriPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    $publicCandidate = __DIR__.'/public'.$uriPath;

    // Also resolve /uploads/* and /storage/* directly from storage/app/public/* without needing symlinks
    if (! is_file($publicCandidate) && ! str_contains($uriPath, '..')) {
        foreach (['/uploads/', '/storage/'] as $storagePrefix) {
            if (str_starts_with($uriPath, $storagePrefix)) {
                $storageCandidate = __DIR__.'/storage/app/public/'.substr($uriPath, strlen($storagePrefix));
                if (is_file($storageCandidate)) {
                    $publicCandidate = $storageCandidate;
                    break;
                }
            }
        }
    }

    if ($uriPath !== '/' && is_file($publicCandidate)) {
        $ext = strtolower(pathinfo($publicCandidate, PATHINFO_EXTENSION));
        $mimeMap = [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'mjs' => 'application/javascript; charset=UTF-8',
            'json' => 'application/json; charset=UTF-8',
            'svg' => 'image/svg+xml',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'pdf' => 'application/pdf',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ];
        if (isset($mimeMap[$ext])) {
            header('Content-Type: '.$mimeMap[$ext]);
            if ($ext === 'pdf') {
                header('Content-Disposition: inline; filename="'.basename($publicCandidate).'"');
            }
            readfile($publicCandidate);

            return true;
        }
    }
}

require __DIR__.'/public/index.php';
