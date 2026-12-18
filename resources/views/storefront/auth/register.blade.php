@extends('layouts.storefront')
@section('meta_title', 'Create Account — ' . ($siteSettings['store_name'] ?? 'Atelier'))

@section('content')
<section class="store-section">
    <div class="store-container max-w-lg mx-auto">
        <div class="text-center mb-10 space-y-2">
            <div class="inline-flex items-center justify-center rounded-2xl bg-[#0E1510] border border-[#D8BE8B]/35 px-4 py-2.5 mb-2 shadow-md">
                <img src="{{ $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png') }}" alt="{{ $siteSettings['store_name'] ?? 'NSB6' }}" class="h-9 w-auto object-contain">
            </div>
            <div class="text-xs uppercase tracking-[0.22em] theme-accent font-semibold">Private Membership</div>
            <h1 class="font-editorial text-4xl font-medium">Create Your Account</h1>
            <p class="text-sm theme-muted">Enjoy seamless checkout, order tracking, warranty registration, and saved wishlists.</p>
        </div>

        <div class="theme-surface border theme-border p-8 space-y-6">
            @if($errors->any())
                <div class="p-3.5 border border-rose-400 bg-rose-50 text-rose-900 text-xs">
                    <ul class="list-disc pl-4 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91"
                               class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Password</label>
                        <input type="password" name="password" required
                               class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-[var(--color-primary)]">
                    </div>
                </div>
                <button type="submit" class="btn-luxury-primary w-full mt-2">Create Account</button>
            </form>

            <div class="pt-5 border-t theme-border text-center text-xs theme-muted">
                Already hold an account?
                <a href="{{ route('login') }}" class="font-semibold text-[var(--color-text)] underline ml-1">Sign In</a>
            </div>
        </div>
    </div>
</section>
@endsection
