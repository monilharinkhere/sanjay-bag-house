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
        nextImg() { this.activeImage = (this.activeImage + 1) % this.gallery.length; },
        prevImg() { this.activeImage = (this.activeImage - 1 + this.gallery.length) % this.gallery.length; },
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
     }" class="store-container py-8 lg:py-14 space-y-20">

    <!-- Glass Pill Breadcrumb -->
    <nav class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel-light text-xs uppercase tracking-widest theme-muted">
        <a href="{{ route('home') }}" class="hover:text-[#141D16] transition">Home</a>
        <span>/</span>
        @if($product->primaryCategory)
            <a href="{{ route('category.show', $product->primaryCategory->slug) }}" class="hover:text-[#141D16] transition">{{ $product->primaryCategory->name }}</a>
            <span>/</span>
        @endif
        <span class="truncate text-[#213224] font-semibold">{{ $product->name }}</span>
    </nav>

    <!-- Primary PDP Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- Interactive Kinetic Cutout Stage + Studio Magnifier Gallery -->
        @php
            $pdpCutout = $product->cutoutImageUrl();
            $hasPdpCutout = str_contains($pdpCutout, '/demo-assets/cutouts/');
            $pdpKineticTitle = strtoupper($product->name);
        @endphp
        <div class="lg:col-span-7 space-y-4">
            <div class="glass-panel-light rounded-3xl p-3 sm:p-4 relative group">
                <div data-parallax-stage
                     class="relative aspect-[4/4.6] overflow-hidden rounded-2xl border border-[#D2D7CD] cursor-zoom-in flex items-center justify-center"
                     :class="(activeImage === 0 && {{ $hasPdpCutout ? 'true' : 'false' }}) ? 'bg-[#111913]' : 'bg-white'"
                     @mouseenter="zoom = true"
                     @mouseleave="zoom = false"
                     @mousemove="const r = $el.getBoundingClientRect(); zoomX = ((event.clientX - r.left)/r.width)*100; zoomY = ((event.clientY - r.top)/r.height)*100;">

                    @if($hasPdpCutout)
                        <template x-if="activeImage === 0">
                            <div class="w-full h-full relative flex items-center justify-center overflow-hidden">
                                {{-- Moving Kinetic Typography BEHIND the PDP Cutout Bag --}}
                                <div data-parallax-bg class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none space-y-2" aria-hidden="true">
                                    <div class="kinetic-marquee-left">
                                        <span class="kinetic-display text-6xl sm:text-8xl text-[#F2F1EC]/85 pr-8">{{ $pdpKineticTitle }} • {{ $product->sku }} •</span>
                                        <span class="kinetic-display text-6xl sm:text-8xl text-[#F2F1EC]/85 pr-8">{{ $pdpKineticTitle }} • {{ $product->sku }} •</span>
                                    </div>
                                    <div class="kinetic-marquee-right">
                                        <span class="kinetic-display text-6xl sm:text-8xl kinetic-stroke-gold pr-8">SANJAY BAG HOUSE • ENGINEERED CARRY •</span>
                                        <span class="kinetic-display text-6xl sm:text-8xl kinetic-stroke-gold pr-8">SANJAY BAG HOUSE • ENGINEERED CARRY •</span>
                                    </div>
                                </div>
                                <div data-parallax-fg class="relative z-20 w-4/5 h-4/5 flex items-center justify-center transition-transform duration-300 ease-out">
                                    <img src="{{ $pdpCutout }}"
                                         alt="{{ $product->name }}"
                                         :style="zoom ? 'transform: scale(1.16)' : ''"
                                         class="max-h-full max-w-full object-contain cutout-levitate transition-transform duration-300">
                                </div>
                            </div>
                        </template>
                    @endif

                    <template x-if="!(activeImage === 0 && {{ $hasPdpCutout ? 'true' : 'false' }})">
                        <img :src="gallery[activeImage]"
                             alt="{{ $product->name }}"
                             :style="zoom ? `transform: scale(1.65); transform-origin: ${zoomX}% ${zoomY}%` : ''"
                             class="w-full h-full object-cover transition-transform duration-200">
                    </template>

                    <div class="pointer-events-none absolute bottom-4 left-4 z-30 px-3.5 py-1.5 rounded-full glass-panel-light font-tech text-[10px] uppercase tracking-[0.18em] font-bold text-[#141F17]">
                        {{ $hasPdpCutout ? '[ KINETIC 3D STAGE — MOVE CURSOR ]' : 'Hover to Inspect Grain' }}
                    </div>

                    @if(count($gallery) > 1)
                        <button type="button" @click.stop="prevImg()" aria-label="Previous Image" class="glass-circle-btn absolute left-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 text-sm">←</button>
                        <button type="button" @click.stop="nextImg()" aria-label="Next Image" class="glass-circle-btn absolute right-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 text-sm">→</button>
                    @endif
                </div>
            </div>

            @if(count($gallery) > 1)
                <div class="cinema-slider-track gap-3 pb-1">
                    <template x-for="(img, idx) in gallery" :key="idx">
                        <button type="button" @click="activeImage = idx"
                                :class="activeImage === idx ? 'ring-2 ring-[#213224] opacity-100' : 'opacity-65 hover:opacity-100'"
                                class="cinema-slide-item w-20 h-24 overflow-hidden rounded-2xl bg-white border border-[#D8DFD4] p-1 cursor-pointer transition">
                            <img :src="img" class="w-full h-full object-cover rounded-xl">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        <!-- Frosted Crystal Glass Buy Box & Atelier Details -->
        <div class="lg:col-span-5 glass-panel-light rounded-3xl p-6 sm:p-8 space-y-6 lg:sticky lg:top-28">
            <div class="space-y-2.5 border-b border-[#D8DFD4] pb-6">
                <div class="flex items-center justify-between text-xs uppercase tracking-[0.18em] font-semibold text-[#3B5240]">
                    <span class="px-3 py-1 rounded-full bg-[#EEF2EC] text-[#213224] text-[10px] font-bold">{{ $product->brand?->name ?? $product->primaryCategory?->name ?? 'Signature Piece' }}</span>
                    <span class="font-mono text-[11px] theme-muted">SKU: <span x-text="displaySku"></span></span>
                </div>

                <h1 class="font-editorial text-3xl sm:text-4xl font-semibold leading-tight pt-1">{{ $product->name }}</h1>

                <div class="flex items-baseline gap-3 pt-1">
                    <span class="text-2xl sm:text-3xl font-bold text-[var(--color-primary)] dark:text-white" x-text="displayPrice"></span>
                    @if($product->isOnSale())
                        <span class="text-sm line-through theme-muted">@money($product->regular_price)</span>
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest bg-[#213224] text-[#F7F7F3] rounded-full">Save {{ $product->discountPercent() }}%</span>
                    @endif
                </div>

                @if($product->rating_count > 0)
                    <div class="text-xs theme-muted pt-1 flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-[#EEF2EC] text-[#8C6D3F] font-bold">★ {{ number_format((float) $product->rating_avg, 1) }}</span>
                        <span>{{ $product->rating_count }} verified collector review{{ $product->rating_count > 1 ? 's' : '' }}</span>
                    </div>
                @endif
            </div>

            @if($product->short_description)
                <p class="text-sm theme-muted leading-relaxed">{{ $product->short_description }}</p>
            @endif

            <!-- Variant Selector -->
            @if($product->variants->isNotEmpty())
                <div class="space-y-2.5">
                    <label class="block text-xs font-bold uppercase tracking-widest">Select Edition / Finish</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <template x-for="v in variants" :key="v.id">
                            <button type="button"
                                    @click="selectedVariantId = v.id"
                                    :class="selectedVariantId === v.id ? 'border-[#213224] bg-[#213224] text-[#F7F7F3] shadow-md' : 'border-[#D8DFD4] bg-white/80 hover:border-[#213224]'"
                                    class="p-3.5 rounded-2xl border text-left text-xs transition cursor-pointer">
                                <div class="font-semibold" x-text="v.name"></div>
                                <div class="opacity-80 text-[11px] mt-0.5" x-text="v.formatted_price + (v.in_stock ? '' : ' · Sold Out')"></div>
                            </button>
                        </template>
                    </div>
                </div>
            @endif

            <!-- Quantity + Add to Bag + Wishlist -->
            <div class="space-y-3 pt-2">
                <div class="flex gap-2.5">
                    <div class="inline-flex items-center rounded-full border border-[#D8DFD4] bg-white/90">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3.5 py-3 text-sm cursor-pointer">−</button>
                        <span class="px-3.5 py-3 text-sm font-bold" x-text="qty"></span>
                        <button type="button" @click="qty++" class="px-3.5 py-3 text-sm cursor-pointer">+</button>
                    </div>
                    <button type="button"
                            :disabled="!canPurchase"
                            @click="$store.commerce.addToCart({{ $product->id }}, qty, selectedVariantId, true)"
                            class="btn-luxury-primary flex-1 disabled:opacity-40">
                        <span x-text="canPurchase ? 'Add to Shopping Bag' : 'Out of Stock'"></span>
                    </button>
                    <button type="button"
                            @click="$store.commerce.toggleWishlist({{ $product->id }})"
                            class="glass-circle-btn w-12 h-12 shrink-0 text-base"
                            title="Save to Wishlist">
                        ♡
                    </button>
                </div>

                <button type="button"
                        x-show="canPurchase"
                        @click="const ok = await $store.commerce.addToCart({{ $product->id }}, qty, selectedVariantId, false); if (ok) window.location.href = '{{ route('checkout.index') }}';"
                        class="btn-luxury-outline w-full">
                    Express Checkout →
                </button>
            </div>

            <!-- Glass Micro-Guarantees -->
            <div class="grid grid-cols-3 gap-2 pt-1 text-center">
                <div class="p-2.5 rounded-2xl bg-[#EEF2EC]/80 text-[10px] font-semibold text-[#213224]">✦ Insured Dispatch</div>
                <div class="p-2.5 rounded-2xl bg-[#EEF2EC]/80 text-[10px] font-semibold text-[#213224]">✦ 5-Yr Warranty</div>
                <div class="p-2.5 rounded-2xl bg-[#EEF2EC]/80 text-[10px] font-semibold text-[#213224]">✦ Easy Returns</div>
            </div>

            <!-- Specifications & Craftsmanship Tabs -->
            <div x-data="{ tab: 'specs' }" class="pt-5 border-t border-[#D8DFD4] space-y-4">
                <div class="flex gap-2 p-1 rounded-full bg-[#EEF2EC] text-[11px] uppercase tracking-wider font-semibold">
                    <button type="button" @click="tab = 'specs'" :class="tab==='specs' ? 'bg-white text-[#141D16] shadow-xs' : 'text-[#556157]'" class="flex-1 py-2 rounded-full transition cursor-pointer">Specs</button>
                    <button type="button" @click="tab = 'story'" :class="tab==='story' ? 'bg-white text-[#141D16] shadow-xs' : 'text-[#556157]'" class="flex-1 py-2 rounded-full transition cursor-pointer">Craft</button>
                    <button type="button" @click="tab = 'shipping'" :class="tab==='shipping' ? 'bg-white text-[#141D16] shadow-xs' : 'text-[#556157]'" class="flex-1 py-2 rounded-full transition cursor-pointer">Delivery</button>
                </div>

                <div x-show="tab === 'specs'" class="space-y-2 text-xs">
                    @forelse(($product->specifications ?? []) as $sk => $sv)
                        @php
                            $specLabel = is_array($sv) ? ($sv['label'] ?? $sv['key'] ?? $sk) : $sk;
                            $specValue = (string) (is_array($sv) ? ($sv['value'] ?? '') : $sv);
                            $isPdfSpec = str_ends_with(strtolower(parse_url($specValue, PHP_URL_PATH) ?: $specValue), '.pdf');
                        @endphp
                        <div class="flex items-center justify-between py-2 border-b border-[#E4EAE1] gap-3">
                            <span class="theme-muted">{{ $specLabel }}</span>
                            @if($isPdfSpec)
                                <a href="{{ $specValue }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#141F17] text-[#F2F1EC] font-tech text-[10px] uppercase tracking-wider font-bold hover:opacity-90">
                                    <span>📄 View / Download PDF</span>
                                    <span>↗</span>
                                </a>
                            @else
                                <span class="font-semibold text-right">{{ $specValue }}</span>
                            @endif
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
                    <p>• Hassle-free return &amp; exchange support via your Client Account.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Verified Reviews & Client Feedback -->
    <div class="border-t border-[#D8DFD4] pt-16 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-5 space-y-4">
            <div class="text-xs uppercase tracking-[0.2em] text-[#8C6D3F] font-semibold">Client Impressions</div>
            <h2 class="font-editorial text-3xl font-semibold">Share Your Experience</h2>
            <form method="POST" action="{{ route('product.reviews.store', $product) }}" class="glass-panel-light rounded-3xl p-6 space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="reviewer_name" value="{{ auth()->user()?->name }}" placeholder="Your Name" required class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5">
                    <input type="email" name="reviewer_email" value="{{ auth()->user()?->email }}" placeholder="Email Address" required class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="rating" class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5">
                        @foreach([5 => '5 ★ Exceptional', 4 => '4 ★ Very Good', 3 => '3 ★ Good', 2 => '2 ★ Fair', 1 => '1 ★ Poor'] as $rv => $rl)
                            <option value="{{ $rv }}">{{ $rl }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title" placeholder="Review Headline" class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5">
                </div>
                <textarea name="comment" rows="3" required placeholder="How has this piece performed on your journeys?" class="w-full rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5"></textarea>
                <button type="submit" class="btn-luxury-primary w-full">Submit Review</button>
            </form>
        </div>

        <div class="lg:col-span-7 space-y-4">
            <h3 class="font-editorial text-2xl font-semibold">Verified Reviews ({{ $product->approvedReviews->count() }})</h3>
            @forelse($product->approvedReviews as $rev)
                <div class="glass-panel-light rounded-3xl p-6 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#EEF2EC] text-[#8C6D3F] font-bold">{{ str_repeat('★', $rev->rating) }}</span>
                        <span class="theme-muted">{{ $rev->created_at?->format('d M Y') }}</span>
                    </div>
                    @if($rev->title)<div class="font-semibold text-sm">{{ $rev->title }}</div>@endif
                    <p class="text-sm theme-muted leading-relaxed">{{ $rev->comment }}</p>
                    <div class="text-xs font-semibold pt-1">
                        {{ $rev->reviewer_name }}
                        @if($rev->is_verified_purchase)<span class="text-[#213224] ml-2">✓ Verified Buyer</span>@endif
                    </div>
                    @if($rev->admin_reply)
                        <div class="mt-3 p-3.5 rounded-2xl bg-[#EEF2EC] border-l-2 border-[#213224] text-xs">
                            <strong>Atelier Concierge:</strong> {{ $rev->admin_reply }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-10 rounded-3xl glass-panel-light text-center text-sm theme-muted">Be the first client to review this piece.</div>
            @endforelse
        </div>
    </div>

    <!-- Interactive Complementary Pieces Horizontal Slider -->
    @if($related->isNotEmpty())
        <div x-data="{
                 scrollNext() { this.$refs.relTrack?.scrollBy({ left: 340, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.relTrack?.scrollBy({ left: -340, behavior: 'smooth' }); }
             }"
             class="border-t border-[#D8DFD4] pt-16 space-y-8">
            <div class="flex items-end justify-between">
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">Complementary Pieces</h2>
                <div class="flex items-center gap-2">
                    <button type="button" @click="scrollPrev()" aria-label="Scroll Left" class="glass-circle-btn w-10 h-10 text-sm">←</button>
                    <button type="button" @click="scrollNext()" aria-label="Scroll Right" class="glass-circle-btn w-10 h-10 text-sm">→</button>
                </div>
            </div>
            <div x-ref="relTrack" class="cinema-slider-track gap-6 pb-3 -mx-1 px-1">
                @foreach($related as $rel)
                    <div class="cinema-slide-item w-[275px] sm:w-[310px]">
                        @include('storefront.partials.product-card', ['product' => $rel])
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recently Viewed -->
    @if($recentlyViewed->isNotEmpty())
        <div class="border-t border-[#D8DFD4] pt-16 space-y-8">
            <h2 class="font-editorial text-2xl sm:text-3xl font-semibold">Recently Viewed</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($recentlyViewed as $rv)
                    @include('storefront.partials.product-card', ['product' => $rv])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
