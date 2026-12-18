@extends('layouts.storefront')
@section('meta_title', 'Client Sign In — ' . ($siteSettings['store_name'] ?? 'Atelier'))

@section('content')
<section class="store-section">
    <div class="store-container max-w-md mx-auto">
        <div class="text-center mb-10 space-y-2">
            <div class="inline-flex items-center justify-center rounded-2xl bg-[#0E1510] border border-[#D8BE8B]/35 px-4 py-2.5 mb-2 shadow-md">
                <img src="{{ $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png') }}" alt="{{ $siteSettings['store_name'] ?? 'NSB6' }}" class="h-9 w-auto object-contain">
            </div>
            <div class="text-xs uppercase tracking-[0.22em] theme-accent font-semibold">Client Atelier</div>
            <h1 class="font-editorial text-4xl font-medium">Sign In</h1>
            <p class="text-sm theme-muted">Access your order history, saved addresses, and private wishlist.</p>
        </div>

        <div class="theme-surface border theme-border p-8 space-y-6">
            @if($errors->any())
                <div class="p-3.5 border border-rose-400 bg-rose-50 text-rose-900 text-xs">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                </div>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs uppercase tracking-wider font-semibold">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs theme-muted hover:underline">Forgot password?</a>
                    </div>
                    <input type="password" name="password" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                </div>
                <label class="inline-flex items-center gap-2 text-xs theme-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1">
                    <span>Keep me signed in on this device</span>
                </label>
                <button type="submit" class="btn-luxury-primary w-full">Sign In</button>
            </form>

            <div class="pt-5 border-t theme-border text-center text-xs theme-muted">
                New to {{ $siteSettings['store_name'] }}?
                <a href="{{ route('register') }}" class="font-semibold text-[var(--color-text)] underline ml-1">Create an Account</a>
            </div>
        </div>
    </div>
</section>
@endsection
