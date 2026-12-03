@extends('layouts.admin')
@section('title', 'Administrator Two-Factor Security')
@section('breadcrumbs')
    <a href="{{ route('admin.roles.index') }}" class="hover:text-amber-600">Roles & Security</a>
    <span>/</span><span>Two-Factor Authentication</span>
@endsection

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Two-Factor Authentication (TOTP)</h1>
        <p class="text-sm text-slate-500 mt-1">Protect your administrator session with RFC 6238 time-based one-time codes (Google Authenticator, 1Password, Authy).</p>
    </div>

    @if($user->two_factor_enabled)
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-emerald-300 dark:border-emerald-800 p-6 space-y-5">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">Enabled & Active</span>
                <span class="text-sm text-slate-500">Your account requires 2FA verification at sign-in.</span>
            </div>

            @if(!empty($user->two_factor_recovery_codes))
                <div class="rounded-xl bg-slate-50 dark:bg-slate-950 p-4 border border-slate-200 dark:border-slate-800">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Emergency Recovery Codes</div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 font-mono text-xs">
                        @foreach($user->two_factor_recovery_codes as $rc)
                            <div class="px-2.5 py-1.5 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-center">{{ $rc }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.security.2fa.disable') }}" class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                @csrf
                <label class="block text-xs font-medium">Confirm Current Password to Disable 2FA</label>
                <div class="flex gap-3">
                    <input type="password" name="current_password" required class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Disable 2FA</button>
                </div>
            </form>
        </div>
    @else
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-5">
            <div>
                <h2 class="font-semibold text-base">Step 1: Add Secret Key to Your Authenticator App</h2>
                <p class="text-xs text-slate-500 mt-1">Enter this Base32 setup key manually or import the URI into your authenticator app:</p>
                <div class="mt-3 p-3 rounded-xl bg-slate-100 dark:bg-slate-950 font-mono text-sm tracking-wider select-all break-all">
                    {{ $pendingSecret }}
                </div>
                <div class="mt-2 text-[11px] font-mono text-slate-400 break-all">{{ $otpAuthUrl }}</div>
            </div>

            <form method="POST" action="{{ route('admin.security.2fa.enable') }}" class="space-y-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                @csrf
                <label class="block text-xs font-semibold uppercase tracking-wide">Step 2: Enter 6-Digit Authenticator Code</label>
                <div class="flex gap-3">
                    <input type="text" name="code" required maxlength="6" placeholder="123456" class="w-44 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-center font-mono tracking-widest text-base">
                    <button type="submit" class="px-5 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Activate Two-Factor Auth</button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
