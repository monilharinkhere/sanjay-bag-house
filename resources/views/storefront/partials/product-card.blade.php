@php
    /** @var \App\Models\Product $product */
    $cutoutUrl = $product->cutoutImageUrl();
    $isCutout = str_contains($cutoutUrl, '/demo-assets/cutouts/');
    $categoryWord = strtoupper($product->primaryCategory?->name ?: 'CARRY');
    $kineticWord = strtoupper(explode(' ', trim($product->name))[0] ?? 'ATELIER');
@endphp

<article class="vibrant-card spotlight-card reveal-up group flex flex-col justify-between overflow-hidden h-full"
         data-cursor="VIEW ↗">
    {{-- Top Swiss Spec Strip --}}
    <div class="px-4 pt-3.5 pb-2.5 flex items-center justify-between border-b border-[#E5E8E0] dark:border-[#263429] text-[10px] font-tech uppercase tracking-[0.18em] text-[#545E56] dark:text-[#A4B0A6]">
        <span class="truncate">[ {{ $categoryWord }} ]</span>
        <div class="flex items-center gap-1.5 shrink-0">
            @if($product->isOnSale())
                <span class="px-2 py-0.5 rounded-full bg-[#9E7B42]/18 text-[#7A5B28] dark:text-[#E6D2A6] font-bold">
                    −{{ $product->discountPercent() }}%
                </span>
            @elseif($product->is_new)
                <span class="px-2 py-0.5 rounded-full bg-[#141F17] text-[#F2F1EC] font-bold">
                    NEW
                </span>
            @else
                <span class="px-2 py-0.5 rounded-full bg-[#E7E9E2] dark:bg-[#1E2B21] text-[#141F17] dark:text-[#E6EAE2] font-bold">
                    ATELIER
                </span>
            @endif
        </div>
    </div>

    {{-- KINETIC STAGE: Moving Oversized Typography BEHIND Floating Cutout Bag --}}
    <div class="relative aspect-[4/4.4] overflow-hidden bg-gradient-to-b from-[#F6F5F0] via-[#ECECE4] to-[#E2E4DB] dark:from-[#162119] dark:via-[#121B14] dark:to-[#0E1510] flex items-center justify-center">
        {{-- Layer 1 (z-10): Continuous Moving Kinetic Typography BEHIND the Product Silhouette --}}
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden opacity-90 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true">
            <div class="kinetic-marquee-fast items-center">
                @for($m = 0; $m < 2; $m++)
                    <div class="flex items-center gap-5 pr-5">
                        <span class="kinetic-display text-5xl sm:text-6xl kinetic-stroke-dark group-hover:text-[#141F17]/12 transition-colors duration-300">{{ $kineticWord }}</span>
                        <span class="kinetic-display text-5xl sm:text-6xl text-[#141F17]/[0.07] dark:text-white/[0.08] group-hover:text-[#141F17]/[0.16] transition-colors duration-300">{{ $categoryWord }}</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Layer 2 (z-20): Floating Real Camera Cutout Bag IN FRONT of the Moving Text --}}
        <a href="{{ route('product.show', $product->slug) }}"
           data-transition-label="{{ strtoupper($product->name) }}"
           class="relative z-20 w-full h-full flex items-center justify-center p-5">
            @if($isCutout)
                <img src="{{ $cutoutUrl }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='/images/placeholder-product.svg';"
                     class="w-[85%] h-[85%] object-contain cutout-card-shadow">
            @else
                <img src="{{ $product->primaryImageUrl() }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='/images/placeholder-product.svg';"
                     class="w-full h-full object-cover rounded-xl transition-transform duration-700 group-hover:scale-105">
            @endif
        </a>

        {{-- Layer 3 (z-30): Wishlist & Quick View Magnetic Triggers --}}
        <div class="absolute top-3 right-3 z-30 flex flex-col gap-2">
            <button type="button"
                    @click.prevent="$store.commerce.toggleWishlist({{ $product->id }})"
                    aria-label="Toggle Wishlist"
                    class="glass-circle-btn w-9 h-9 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                </svg>
            </button>
            <button type="button"
                    @click.prevent="$store.commerce.openQuickView('{{ $product->slug }}')"
                    title="Quick View"
                    class="glass-circle-btn w-9 h-9 shadow-sm opacity-0 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Bottom Crisp White Defined Component Footer --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between bg-white dark:bg-[#151F18] border-t border-[#E5E8E0] dark:border-[#263429]">
        <div>
            <h3 class="font-kinetic text-base sm:text-[17px] font-bold tracking-tight leading-snug line-clamp-1">
                <a href="{{ route('product.show', $product->slug) }}"
                   data-transition-label="{{ strtoupper($product->name) }}"
                   class="hover:text-[#283C2C] dark:hover:text-[#D8BE8B] transition-colors">
                    {{ $product->name }}
                </a>
            </h3>
        </div>

        <div class="pt-3.5 mt-3.5 border-t border-[#ECEEE8] dark:border-[#223026] flex items-center justify-between gap-2">
            <div>
                <div class="flex items-baseline gap-2">
                    <span class="font-bold text-[15px] text-[#111813] dark:text-white">@money($product->effectivePrice())</span>
                    @if($product->isOnSale())
                        <span class="text-xs line-through opacity-45">@money($product->regular_price)</span>
                    @endif
                </div>
                @if($product->rating_count > 0)
                    <span class="font-tech text-[10px] text-[#7A5B28] dark:text-[#D8BE8B]">★ {{ number_format((float) $product->rating_avg, 1) }} ({{ $product->rating_count }})</span>
                @endif
            </div>

            @if($product->isInStock())
                <button type="button"
                        @click.prevent="$store.commerce.addToCart({{ $product->id }}, 1, {{ $product->variants->first()?->id ?? 'null' }})"
                        class="px-3.5 py-2 rounded-full bg-[#141F17] text-[#F2F1EC] hover:bg-[#283C2C] font-tech text-[10px] font-bold uppercase tracking-[0.14em] transition cursor-pointer">
                    + BAG
                </button>
            @else
                <span class="font-tech text-[10px] uppercase tracking-widest text-rose-700">Sold Out</span>
            @endif
        </div>
    </div>
</article>
