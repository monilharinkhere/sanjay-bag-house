<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CustomerGroup;
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }

        return view('storefront.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'customer-login:'.Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please wait {$seconds} seconds.",
            ]);
        }

        $oldSessionId = $request->session()->getId();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'email' => 'Invalid email address or password.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();
        if ($user->status !== 'active') {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Your account is currently suspended. Please contact concierge support.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $this->mergeGuestState($oldSessionId, $user);

        return redirect()->intended(route('account.dashboard'));
    }

    public function showRegister(SettingsService $settings): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }

        if (! $settings->get('customer_registration_enabled', true)) {
            return redirect()->route('login')->with('error', 'New customer registration is currently disabled.');
        }

        return view('storefront.auth.register');
    }

    public function register(Request $request, SettingsService $settings): RedirectResponse
    {
        if (! $settings->get('customer_registration_enabled', true)) {
            abort(403, 'Customer registration is disabled.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $oldSessionId = $request->session()->getId();
        $defaultGroup = CustomerGroup::where('is_default', true)->first();

        $user = User::create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'customer_group_id' => $defaultGroup?->id,
            'is_admin' => false,
            'status' => 'active',
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        SystemNotification::create([
            'audience' => 'admin',
            'event_type' => 'customer_registered',
            'title' => 'New Customer Registration',
            'message' => "{$user->name} ({$user->email}) created an account.",
            'action_url' => '/admin/customers/'.$user->id,
            'severity' => 'info',
            'created_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->mergeGuestState($oldSessionId, $user);

        return redirect()->route('account.dashboard')->with('success', 'Welcome to '.$settings->get('store_name').'. Your account is ready.');
    }

    public function showForgotPassword(): View
    {
        return view('storefront.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', Str::lower($data['email']))->first();
        if ($user) {
            $plainToken = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );

            $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);

            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "Reset your password for ".config('app.name', 'Sanjay Bag House').":\n\n{$resetUrl}\n\nThis link expires in 60 minutes.",
                    function ($message) use ($user) {
                        $message->to($user->email)->subject('Password Reset Instructions — '.config('app.name', 'Sanjay Bag House'));
                    }
                );
            } catch (\Throwable $e) {
                logger()->warning('Password reset email delivery failed: '.$e->getMessage());
            }

            if (! app()->environment('production')) {
                logger()->info('Password reset link generated', [
                    'email' => $user->email,
                    'url' => $resetUrl,
                ]);
            }
        }

        return back()->with('status', 'If an account matches that email address, password recovery instructions have been dispatched.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('storefront.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', Str::lower($data['email']))
            ->first();

        if (! $record || ! Hash::check($data['token'], $record->token)) {
            throw ValidationException::withMessages([
                'email' => 'This password reset link is invalid or has expired.',
            ]);
        }

        if ($record->created_at && \Illuminate\Support\Carbon::parse($record->created_at)->diffInMinutes(now()) > 60) {
            DB::table('password_reset_tokens')->where('email', Str::lower($data['email']))->delete();
            throw ValidationException::withMessages([
                'email' => 'This password reset link has expired. Please request a new one.',
            ]);
        }

        $user = User::where('email', Str::lower($data['email']))->firstOrFail();
        $user->update(['password' => $data['password']]);
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been updated. Please sign in.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function mergeGuestState(string $oldSessionId, User $user): void
    {
        if (! $oldSessionId) {
            return;
        }

        $guestCart = Cart::where('session_id', $oldSessionId)->whereNull('user_id')->whereNull('converted_order_id')->first();
        if ($guestCart) {
            $userCart = Cart::where('user_id', $user->id)->whereNull('converted_order_id')->first();
            if (! $userCart) {
                $guestCart->update([
                    'user_id' => $user->id,
                    'session_id' => session()->getId(),
                ]);
            } else {
                foreach ($guestCart->items as $item) {
                    $existing = $userCart->items()
                        ->where('product_id', $item->product_id)
                        ->where('product_variant_id', $item->product_variant_id)
                        ->first();
                    if ($existing) {
                        $existing->increment('quantity', $item->quantity);
                    } else {
                        $userCart->items()->create($item->only(['product_id', 'product_variant_id', 'quantity', 'unit_price', 'options']));
                    }
                }
                if (! $userCart->coupon_code && $guestCart->coupon_code) {
                    $userCart->update(['coupon_code' => $guestCart->coupon_code]);
                }
                $guestCart->delete();
            }
        }

        Wishlist::where('session_id', $oldSessionId)->whereNull('user_id')->update([
            'user_id' => $user->id,
        ]);
    }
}
