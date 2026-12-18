@extends('layouts.storefront')
@section('meta_title', 'Password Recovery — ' . ($siteSettings['store_name'] ?? 'Atelier'))

@section('content')
<section class="store-section">
    <div class="store-container max-w-md mx-auto">
        <div class="text-center mb-8 space-y-2">
            <h1 class="font-editorial text-4xl font-medium">Password Recovery</h1>
            <p class="text-sm theme-muted">Enter your registered email to receive a secure password reset link.</p>
        </div>

        <div class="theme-surface border theme-border p-8 space-y-5">
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border theme-border bg-transparent px-4 py-3 text-sm focus:outline-none">
                </div>
                <button type="submit" class="btn-luxury-primary w-full">Send Recovery Link</button>
            </form>
            <div class="text-center text-xs theme-muted">
                <a href="{{ route('login') }}" class="underline">← Back to Sign In</a>
            </div>
        </div>
    </div>
</section>
@endsection
