@extends('layouts.storefront')
@section('meta_title', 'Saved Wishlist — '.$siteSettings['store_name'])

@section('content')
<div class="store-container py-14 lg:py-20 space-y-10">
    <div class="border-b theme-border pb-6">
        <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Saved Selection</div>
        <h1 class="font-editorial text-4xl font-semibold mt-1">Your Wishlist ({{ $products->count() }})</h1>
    </div>

    @if($products->isNotEmpty())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                @include('storefront.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @else
        <div class="p-16 border theme-border theme-surface text-center space-y-4">
            <h2 class="font-editorial text-3xl">Your wishlist is empty</h2>
            <p class="text-sm theme-muted">Tap the heart icon on any piece to save it for future journeys.</p>
            <a href="{{ route('shop') }}" class="btn-luxury-primary">Explore Collection</a>
        </div>
    @endif
</div>
@endsection
