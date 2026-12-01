<?php

namespace App\Http\Middleware;

use App\Support\InstallerState;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        $installed = InstallerState::isInstalled();
        $isInstallRoute = $request->is('install') || $request->is('install/*');

        if (! $installed && ! $isInstallRoute && ! $request->is('up')) {
            return redirect('/install');
        }

        if ($installed && $isInstallRoute) {
            abort(404);
        }

        return $next($request);
    }
}
