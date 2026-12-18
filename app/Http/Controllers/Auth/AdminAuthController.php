<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isStaff() && Auth::user()->status === 'active') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'admin-login:'.Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Too many sign-in attempts. Please retry in {$seconds} seconds.",
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'email' => 'Invalid administrator credentials.',
            ]);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isStaff() || $user->status !== 'active') {
            Auth::logout();
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'email' => 'This account does not have active administrator access.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        if ($user->two_factor_enabled && $user->two_factor_secret) {
            $request->session()->put('admin_2fa_verified', false);
            AuditLogService::log('auth.2fa_challenge', 'auth', 'Administrator initiated two-factor verification.', $user);

            return redirect()->route('admin.2fa.challenge');
        }

        $request->session()->put('admin_2fa_verified', true);
        AuditLogService::log('auth.login', 'auth', 'Administrator signed into control center.', $user);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showTwoFactorChallenge(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->isStaff()) {
            return redirect()->route('admin.login');
        }
        if (! $user->two_factor_enabled || $request->session()->get('admin_2fa_verified', false)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.two-factor');
    }

    public function verifyTwoFactor(Request $request, TotpService $totp): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $throttleKey = 'admin-2fa:'.$user->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Too many verification attempts. Please wait a minute.',
            ]);
        }

        $code = strtoupper(trim($data['code']));
        $verified = false;

        if ($user->two_factor_secret && $totp->verify($user->two_factor_secret, $code)) {
            $verified = true;
        } else {
            $recovery = $user->two_factor_recovery_codes ?? [];
            if (in_array($code, $recovery, true)) {
                $verified = true;
                $user->update([
                    'two_factor_recovery_codes' => array_values(array_diff($recovery, [$code])),
                ]);
            }
        }

        if (! $verified) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'code' => 'Invalid authentication code or recovery code.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->put('admin_2fa_verified', true);
        AuditLogService::log('auth.2fa_verified', 'auth', 'Administrator completed two-factor authentication.', $user);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            AuditLogService::log('auth.logout', 'auth', 'Administrator signed out.', Auth::user());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
