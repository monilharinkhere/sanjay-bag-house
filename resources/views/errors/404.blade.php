@extends('layouts.storefront')
@section('meta_title', 'Page Not Found — '.($siteSettings['store_name'] ?? 'Storefront'))

@section('content')
<div class="store-container py-28 text-center space-y-6 max-w-xl">
    <div class="text-xs uppercase tracking-[0.25em] theme-accent font-semibold">404 — Destination Unavailable</div>
    <h1 class="font-editorial text-5xl sm:text-6xl font-semibold">This Route Has Moved</h1>
    <p class="text-sm sm:text-base theme-muted leading-relaxed">
        The page or archival piece you are looking for may have moved or retired from our active collection.
    </p>
    <div class="flex justify-center gap-4 pt-2">
        <a href="{{ route('home') }}" class="btn-luxury-primary">Return Home</a>
        <a href="{{ route('shop') }}" class="btn-luxury-outline">Explore Catalog</a>
    </div>
</div>
@endsection
