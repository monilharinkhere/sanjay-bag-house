<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('admin.login'));
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isStaff() || $user->status !== 'active') {
            Auth::logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Administrator access is required or your account is inactive.',
            ]);
        }

        if ($user->two_factor_enabled && ! $request->session()->get('admin_2fa_verified', false)) {
            if (! $request->routeIs('admin.2fa.*') && ! $request->routeIs('admin.logout')) {
                return redirect()->route('admin.2fa.challenge');
            }
        }

        if ($permission !== null && ! $user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'You do not have permission to perform this action ('.$permission.').',
                ], 403);
            }

            abort(403, 'Insufficient permissions: '.$permission);
        }

        return $next($request);
    }
}
