<?php

namespace App\Http\Middleware;

use App\Models\SeoRedirect;
use App\Support\InstallerState;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class HandleSeoRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && InstallerState::isInstalled() && ! $request->is('admin*') && ! $request->is('install*')) {
            try {
                if (Schema::hasTable('seo_redirects')) {
                    $path = '/'.ltrim($request->path(), '/');
                    $redirect = SeoRedirect::query()
                        ->where('is_active', true)
                        ->whereIn('source_path', [$path, rtrim($path, '/')])
                        ->first();

                    if ($redirect && $redirect->target_url !== $path) {
                        $redirect->increment('hits_count', 1, ['last_hit_at' => now()]);

                        return redirect($redirect->target_url, (int) ($redirect->status_code ?: 301));
                    }
                }
            } catch (\Throwable) {
            }
        }

        return $next($request);
    }
}
