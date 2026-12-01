@extends('layouts.storefront')
@section('meta_title', 'Set New Password — ' . ($siteSettings['store_name'] ?? 'Atelier'))

@section('content')
<section class="store-section">
    <div class="store-container max-w-md mx-auto">
        <div class="text-center mb-8 space-y-2">
            <h1 class="font-editorial text-4xl font-medium">Set New Password</h1>
            <p class="text-sm theme-muted">Choose a strong password of at least 8 characters.</p>
        </div>

        <div class="theme-surface border theme-border p-8">
            @if($errors->any())
                <div class="mb-4 p-3 border border-rose-400 bg-rose-50 text-rose-900 text-xs">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">New Password</label>
                    <input type="password" name="password" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm">
                </div>
                <button type="submit" class="btn-luxury-primary w-full">Update Password</button>
            </form>
        </div>
    </div>
</section>
@endsection
