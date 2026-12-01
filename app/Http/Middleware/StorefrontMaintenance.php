<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use App\Support\InstallerState;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StorefrontMaintenance
{
    public function __construct(private readonly SettingsService $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! InstallerState::isInstalled()) {
            return $next($request);
        }

        if ($request->is('admin*') || $request->is('install*') || $request->is('up') || $request->is('webhooks/*')) {
            return $next($request);
        }

        $maintenance = (bool) $this->settings->get('maintenance_mode', false);
        if ($maintenance) {
            $user = Auth::user();
            if (! ($user && $user->is_admin && $user->status === 'active')) {
                return response()->view('storefront.maintenance', [
                    'storeName' => $this->settings->get('store_name', 'Atelier'),
                    'message' => $this->settings->get('maintenance_message', 'We will be back shortly.'),
                ], 503);
            }
        }

        return $next($request);
    }
}
