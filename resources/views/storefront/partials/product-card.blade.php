@php
    /** @var \App\Models\Product $product */
@endphp

<article class="vibrant-card spotlight-card reveal-up group relative flex flex-col justify-between p-3 sm:p-3.5">
    <div class="editorial-image-wrap aspect-[4/5] mb-3.5">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full relative">
            <img src="{{ $product->primaryImageUrl() }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="zoom-on-hover w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#18231A]/45 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </a>

        <!-- Refined Light & Olive Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none z-10">
            @if($product->isOnSale())
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-white bg-[#213224] rounded-full shadow-xs">
                    -{{ $product->discountPercent() }}%
                </span>
            @endif
            @if($product->is_new)
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-[#213224] bg-[#F4F6F2]/95 border border-[#D4DDD0] rounded-full shadow-xs">
                    New Arrival
                </span>
            @endif
        </div>

        <!-- Clean Light Wishlist Button -->
        <button type="button"
                @click.prevent="$store.commerce.toggleWishlist({{ $product->id }})"
                aria-label="Toggle Wishlist"
                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/95 text-[#213224] hover:bg-[#213224] hover:text-white shadow-sm flex items-center justify-center hover:scale-105 transition-all duration-300 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
            </svg>
        </button>

        <!-- Slide-Up Quick Action Bar -->
        <div class="absolute inset-x-2.5 bottom-2.5 z-10 flex gap-2 opacity-0 translate-y-2.5 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            @if($product->isInStock())
                <button type="button"
                        @click.prevent="$store.commerce.addToCart({{ $product->id }}, 1, {{ $product->variants->first()?->id ?? 'null' }})"
                        class="flex-1 py-2.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-[#F7F7F3] bg-[#213224] hover:bg-[#2E4432] rounded-full shadow-md transition cursor-pointer">
                    + Quick Add
                </button>
            @else
                <span class="flex-1 py-2.5 px-3 text-center text-[11px] font-semibold uppercase tracking-wider bg-stone-900/85 text-white rounded-full">Sold Out</span>
            @endif
            <button type="button"
                    @click.prevent="$store.commerce.openQuickView('{{ $product->slug }}')"
                    title="Quick View"
                    class="px-3.5 py-2.5 text-[11px] font-semibold bg-white/95 text-[#182119] rounded-full shadow-md hover:bg-white transition cursor-pointer">
                Quick View
            </button>
        </div>
    </div>

    <div class="relative z-10 px-1 pb-1 space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            @if($product->primaryCategory)
                <span class="text-[10px] font-semibold uppercase tracking-[0.16em] theme-muted truncate">
                    {{ $product->primaryCategory->name }}
                </span>
            @else
                <span></span>
            @endif
            @if($product->rating_count > 0)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#EEF2EC] text-[#2B4030] text-[11px] font-semibold shrink-0">
                    ★ {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>

        <h3 class="font-semibold text-sm sm:text-[15px] leading-snug line-clamp-1">
            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-[var(--color-secondary)] transition-colors">{{ $product->name }}</a>
        </h3>

        <div class="flex items-baseline gap-2 pt-0.5">
            <span class="font-bold text-base text-[var(--color-primary)] dark:text-white">@money($product->effectivePrice())</span>
            @if($product->isOnSale())
                <span class="text-xs line-through opacity-45">@money($product->regular_price)</span>
            @endif
        </div>
    </div>
</article>
