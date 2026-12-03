<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        $isPreviewProxy = $request->header('Sec-Fetch-Dest') === 'iframe'
            || str_contains($host, '.e2b.')
            || str_contains($host, '.arena.');

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (app()->environment('production') && ! $isPreviewProxy) {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            if ($request->isSecure() || $request->header('X-Forwarded-Proto') === 'https') {
                $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            }
        }

        return $response;
    }
}
