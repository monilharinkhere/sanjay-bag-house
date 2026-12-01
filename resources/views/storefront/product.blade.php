@extends('layouts.storefront')
@section('meta_title', ($product->meta_title ?: $product->name).' — '.$siteSettings['store_name'])
@section('meta_description', $product->meta_description ?: $product->short_description)
@if($product->canonical_url) @section('canonical_url', $product->canonical_url) @endif
@section('og_type', 'product')
@section('og_image', url($product->primaryImageUrl()))

@php
    $gallery = collect([$product->primaryImageUrl()])
        ->merge($product->images->map(fn ($i) => $i->url()))
        ->unique()
        ->values()
        ->all();

    $variantsJson = $product->variants->map(fn ($v) => [
        'id' => $v->id,
        'name' => $v->name,
        'sku' => $v->sku,
        'price' => $v->effectivePrice(),
        'formatted_price' => $settingsService->formatMoney($v->effectivePrice()),
        'regular_price' => (float) $v->regular_price,
        'formatted_regular' => $settingsService->formatMoney((float) $v->regular_price),
        'on_sale' => $v->sale_price !== null && (float) $v->sale_price < (float) $v->regular_price,
        'in_stock' => !$product->manage_stock || $product->allow_backorders || ($v->stock_quantity - $v->reserved_quantity) > 0,
        'stock' => max(0, $v->stock_quantity - $v->reserved_quantity),
    ])->values()->all();

    $jsonLdProduct = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->sku,
        'description' => strip_tags($product->short_description ?: $product->description ?: $product->name),
        'image' => array_map(fn ($u) => url($u), $gallery),
        'brand' => ['@type' => 'Brand', 'name' => $product->brand?->name ?? $siteSettings['store_name']],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('product.show', $product->slug),
            'priceCurrency' => $currencyCode,
            'price' => number_format($product->effectivePrice(), 2, '.', ''),
            'availability' => $product->isInStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ];
    if ($product->rating_count > 0) {
        $jsonLdProduct['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $product->rating_avg,
            'reviewCount' => $product->rating_count,
        ];
    }

    $breadcrumbItems = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')]];
    if ($product->primaryCategory) {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $product->primaryCategory->name, 'item' => route('category.show', $product->primaryCategory->slug)];
    }
    $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => count($breadcrumbItems) + 1, 'name' => $product->name, 'item' => route('product.show', $product->slug)];
@endphp

@push('seo')
<script type="application/ld+json">{!! json_encode($jsonLdProduct, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumbItems], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div x-data="{
        gallery: @js($gallery),
        activeImage: 0,
        zoom: false,
        zoomX: 50,
        zoomY: 50,
        qty: 1,
        variants: @js($variantsJson),
        selectedVariantId: {{ $product->variants->first()?->id ?? 'null' }},
        get currentVariant() {
            return this.variants.find(v => v.id === this.selectedVariantId) || null;
        },
        get displayPrice() {
            return this.currentVariant ? this.currentVariant.formatted_price : '{{ $settingsService->formatMoney($product->effectivePrice()) }}';
        },
        get displaySku() {
            return this.currentVariant ? this.currentVariant.sku : '{{ $product->sku }}';
        },
        get canPurchase() {
            return this.currentVariant ? this.currentVariant.in_stock : {{ $product->isInStock() ? 'true' : 'false' }};
        }
     }" class="store-container py-10 lg:py-16 space-y-20">

    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-xs uppercase tracking-widest theme-muted">
        <a href="{{ route('home') }}" class="hover:underline">Home</a>
        <span>/</span>
        @if($product->primaryCategory)
            <a href="{{ route('category.show', $product->primaryCategory->slug) }}" class="hover:underline">{{ $product->primaryCategory->name }}</a>
            <span>/</span>
        @endif
        <span class="truncate">{{ $product->name }}</span>
    </nav>

    <!-- Primary PDP Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
        <!-- Interactive Gallery + Hover Zoom -->
        <div class="lg:col-span-7 space-y-4">
            <div class="p-2 rounded-3xl bg-gradient-to-br from-orange-500/25 via-fuchsia-500/20 to-indigo-600/25 shadow-2xl">
                <div class="relative aspect-[4/5] overflow-hidden rounded-2xl theme-surface cursor-zoom-in"
                     @mouseenter="zoom = true"
                     @mouseleave="zoom = false"
                     @mousemove="const r = $el.getBoundingClientRect(); zoomX = ((event.clientX - r.left)/r.width)*100; zoomY = ((event.clientY - r.top)/r.height)*100;">
                    <img :src="gallery[activeImage]"
                         alt="{{ $product->name }}"
                         :style="zoom ? `transform: scale(1.65); transform-origin: ${zoomX}% ${zoomY}%` : ''"
                         class="w-full h-full object-cover transition-transform duration-200">
                </div>
            </div>

            @if(count($gallery) > 1)
                <div class="grid grid-cols-5 gap-3">
                    <template x-for="(img, idx) in gallery" :key="idx">
                        <button type="button" @click="activeImage = idx"
                                :class="activeImage === idx ? 'ring-2 ring-[var(--color-accent)]' : 'opacity-70 hover:opacity-100'"
                                class="aspect-square overflow-hidden rounded-2xl border theme-border cursor-pointer">
                            <img :src="img" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        <!-- Product Buy Box & Atelier Details -->
        <div class="lg:col-span-5 vibrant-card p-6 sm:p-8 space-y-6 lg:sticky lg:top-28">
            <div class="space-y-2 border-b theme-border pb-6">
                <div class="flex items-center justify-between text-xs uppercase tracking-[0.18em] font-bold text-[var(--color-accent)]">
                    <span>{{ $product->brand?->name ?? $product->primaryCategory?->name ?? 'Signature Piece' }}</span>
                    <span class="font-mono theme-muted">SKU: <span x-text="displaySku"></span></span>
                </div>
                <h1 class="font-editorial text-3xl sm:text-4xl font-bold leading-tight">{{ $product->name }}</h1>

                <div class="flex items-baseline gap-3 pt-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-[var(--color-primary)] dark:text-white" x-text="displayPrice"></span>
                    @if($product->isOnSale())
                        <span class="text-sm line-through theme-muted">@money($product->regular_price)</span>
                        <span class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest bg-gradient-to-r from-rose-500 to-orange-500 text-white rounded-full shadow-sm">Save {{ $product->discountPercent() }}%</span>
                    @endif
                </div>

                @if($product->rating_count > 0)
                    <div class="text-xs theme-muted pt-1">
                        <span class="text-amber-500">★★★★★</span> {{ number_format((float) $product->rating_avg, 1) }} ({{ $product->rating_count }} verified review{{ $product->rating_count > 1 ? 's' : '' }})
                    </div>
                @endif
            </div>

            @if($product->short_description)
                <p class="text-sm theme-muted leading-relaxed">{{ $product->short_description }}</p>
            @endif

            <!-- Variant Selector -->
            @if($product->variants->isNotEmpty())
                <div class="space-y-2.5">
                    <label class="block text-xs font-bold uppercase tracking-widest">Select Edition / Size</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <template x-for="v in variants" :key="v.id">
                            <button type="button"
                                    @click="selectedVariantId = v.id"
                                    :class="selectedVariantId === v.id ? 'border-transparent bg-gradient-to-r from-indigo-900 to-violet-800 text-white shadow-md' : 'theme-border theme-surface hover:border-[var(--color-accent)]'"
                                    class="p-3.5 rounded-2xl border text-left text-xs transition cursor-pointer">
                                <div class="font-bold" x-text="v.name"></div>
                                <div class="opacity-80 text-[11px] mt-0.5" x-text="v.formatted_price + (v.in_stock ? '' : ' · Sold Out')"></div>
                            </button>
                        </template>
                    </div>
                </div>
            @endif

            <!-- Quantity + Add to Bag + Buy Now -->
            <div class="space-y-3 pt-2">
                <div class="flex gap-3">
                    <div class="inline-flex items-center border theme-border theme-surface">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3.5 py-3 text-sm cursor-pointer">−</button>
                        <span class="px-4 py-3 text-sm font-semibold" x-text="qty"></span>
                        <button type="button" @click="qty++" class="px-3.5 py-3 text-sm cursor-pointer">+</button>
                    </div>
                    <button type="button"
                            :disabled="!canPurchase"
                            @click="$store.commerce.addToCart({{ $product->id }}, qty, selectedVariantId, true)"
                            class="btn-luxury-primary flex-1 disabled:opacity-40">
                        <span x-text="canPurchase ? 'Add to Shopping Bag' : 'Currently Out of Stock'"></span>
                    </button>
                    <button type="button"
                            @click="$store.commerce.toggleWishlist({{ $product->id }})"
                            class="px-4 border theme-border theme-surface hover:border-[var(--color-primary)] transition cursor-pointer"
                            title="Save to Wishlist">
                        ♡
                    </button>
                </div>

                <button type="button"
                        x-show="canPurchase"
                        @click="const ok = await $store.commerce.addToCart({{ $product->id }}, qty, selectedVariantId, false); if (ok) window.location.href = '{{ route('checkout.index') }}';"
                        class="btn-luxury-outline w-full">
                    Express Buy Now →
                </button>
            </div>

            <!-- Specifications & Craftsmanship Accordion -->
            <div x-data="{ tab: 'specs' }" class="pt-6 border-t theme-border space-y-4">
                <div class="flex gap-6 border-b theme-border text-xs uppercase tracking-widest font-semibold">
                    <button type="button" @click="tab = 'specs'" :class="tab==='specs' ? 'border-b-2 border-[var(--color-primary)] pb-2.5' : 'theme-muted pb-2.5'" class="cursor-pointer">Specifications</button>
                    <button type="button" @click="tab = 'story'" :class="tab==='story' ? 'border-b-2 border-[var(--color-primary)] pb-2.5' : 'theme-muted pb-2.5'" class="cursor-pointer">Craftsmanship</button>
                    <button type="button" @click="tab = 'shipping'" :class="tab==='shipping' ? 'border-b-2 border-[var(--color-primary)] pb-2.5' : 'theme-muted pb-2.5'" class="cursor-pointer">Delivery & Care</button>
                </div>

                <div x-show="tab === 'specs'" class="space-y-2 text-xs">
                    @forelse(($product->specifications ?? []) as $sk => $sv)
                        <div class="flex justify-between py-1.5 border-b theme-border">
                            <span class="theme-muted">{{ is_array($sv) ? ($sv['label'] ?? $sv['key'] ?? $sk) : $sk }}</span>
                            <span class="font-medium">{{ is_array($sv) ? ($sv['value'] ?? '') : $sv }}</span>
                        </div>
                    @empty
                        <p class="theme-muted">Precision crafted to house standards.</p>
                    @endforelse
                </div>

                <div x-cloak x-show="tab === 'story'" class="editorial-prose text-sm">
                    {!! $product->description ?: '<p>Hand-assembled in small batches with reinforced seams and archival hardware.</p>' !!}
                </div>

                <div x-cloak x-show="tab === 'shipping'" class="text-xs theme-muted space-y-2 leading-relaxed">
                    <p>• Insured doorstep dispatch across India with live courier tracking.</p>
                    <p>• Complimentary shipping on qualifying orders above @money((float) ($siteSettings['free_shipping_threshold'] ?? 4999)).</p>
                    <p>• Hassle-free return & exchange support via your Client Account.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Verified Reviews & Client Feedback -->
    <div class="border-t theme-border pt-16 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-5 space-y-4">
            <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Client Impressions</div>
            <h2 class="font-editorial text-3xl font-semibold">Share Your Experience</h2>
            <form method="POST" action="{{ route('product.reviews.store', $product) }}" class="p-6 border theme-border theme-surface space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="reviewer_name" value="{{ auth()->user()?->name }}" placeholder="Your Name" required class="border theme-border bg-transparent px-3 py-2.5">
                    <input type="email" name="reviewer_email" value="{{ auth()->user()?->email }}" placeholder="Email Address" required class="border theme-border bg-transparent px-3 py-2.5">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="rating" class="border theme-border bg-transparent px-3 py-2.5">
                        @foreach([5 => '5 ★ Exceptional', 4 => '4 ★ Very Good', 3 => '3 ★ Good', 2 => '2 ★ Fair', 1 => '1 ★ Poor'] as $rv => $rl)
                            <option value="{{ $rv }}">{{ $rl }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title" placeholder="Review Headline" class="border theme-border bg-transparent px-3 py-2.5">
                </div>
                <textarea name="comment" rows="3" required placeholder="How has this piece performed on your journeys?" class="w-full border theme-border bg-transparent px-3 py-2.5"></textarea>
                <button type="submit" class="btn-luxury-primary w-full">Submit Review</button>
            </form>
        </div>

        <div class="lg:col-span-7 space-y-4">
            <h3 class="font-editorial text-2xl font-semibold">Verified Reviews ({{ $product->approvedReviews->count() }})</h3>
            @forelse($product->approvedReviews as $rev)
                <div class="p-6 border theme-border theme-surface space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-amber-500">{{ str_repeat('★', $rev->rating) }}</span>
                        <span class="theme-muted">{{ $rev->created_at?->format('d M Y') }}</span>
                    </div>
                    @if($rev->title)<div class="font-semibold text-sm">{{ $rev->title }}</div>@endif
                    <p class="text-sm theme-muted leading-relaxed">{{ $rev->comment }}</p>
                    <div class="text-xs font-medium pt-1">
                        {{ $rev->reviewer_name }}
                        @if($rev->is_verified_purchase)<span class="text-emerald-700 ml-2">✓ Verified Buyer</span>@endif
                    </div>
                    @if($rev->admin_reply)
                        <div class="mt-3 p-3 theme-surface-alt border-l-2 border-[var(--color-accent)] text-xs">
                            <strong>Atelier Concierge:</strong> {{ $rev->admin_reply }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-10 border border-dashed theme-border text-center text-sm theme-muted">Be the first client to review this piece.</div>
            @endforelse
        </div>
    </div>

    <!-- Related Pieces -->
    @if($related->isNotEmpty())
        <div class="border-t theme-border pt-16 space-y-8">
            <h2 class="font-editorial text-3xl font-semibold">Complementary Pieces</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($related as $rel)
                    @include('storefront.partials.product-card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recently Viewed -->
    @if($recentlyViewed->isNotEmpty())
        <div class="border-t theme-border pt-16 space-y-8">
            <h2 class="font-editorial text-2xl font-semibold">Recently Viewed</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($recentlyViewed as $rv)
                    @include('storefront.partials.product-card', ['product' => $rv])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
