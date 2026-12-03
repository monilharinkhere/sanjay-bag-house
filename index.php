<?php

declare(strict_types=1);

/**
 * Zero-Configuration Root Entrypoint.
 * Supports direct root extraction (Hostinger public_html, Nginx root, or `php -S localhost:8000` without `-t public`).
 */
if (PHP_SAPI === 'cli-server') {
    $uriPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    $publicCandidate = __DIR__.'/public'.$uriPath;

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
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
        ];
        if (isset($mimeMap[$ext])) {
            header('Content-Type: '.$mimeMap[$ext]);
        }
        readfile($publicCandidate);

        return true;
    }
}

require __DIR__.'/public/index.php';
