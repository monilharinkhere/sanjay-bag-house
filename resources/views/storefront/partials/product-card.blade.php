@php
    /** @var \App\Models\Product $product */
@endphp

<article class="vibrant-card spotlight-card reveal-up group relative flex flex-col justify-between p-3 sm:p-3.5 h-full">
    <div class="editorial-image-wrap aspect-[4/5] mb-3.5 border border-[#EAEFE7]">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full relative bg-white">
            <img src="{{ $product->primaryImageUrl() }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="zoom-on-hover w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#101812]/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </a>

        <!-- Frosted Glass Status Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none z-10">
            @if($product->isOnSale())
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-[#F7F7F3] bg-[#1E2E21]/90 backdrop-blur-md border border-white/20 rounded-full shadow-sm">
                    -{{ $product->discountPercent() }}%
                </span>
            @endif
            @if($product->is_new)
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-[#18241A] bg-white/82 backdrop-blur-md border border-white/90 rounded-full shadow-xs">
                    New Release
                </span>
            @endif
        </div>

        <!-- Frosted Glass Wishlist Button -->
        <button type="button"
                @click.prevent="$store.commerce.toggleWishlist({{ $product->id }})"
                aria-label="Toggle Wishlist"
                class="glass-circle-btn absolute top-3 right-3 z-10 w-9 h-9">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
            </svg>
        </button>

        <!-- Frosted Smoked-Glass Slide-Up Quick Dock -->
        <div class="absolute inset-x-2.5 bottom-2.5 z-10 p-1.5 rounded-full glass-dock-dark flex items-center gap-1.5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            @if($product->isInStock())
                <button type="button"
                        @click.prevent="$store.commerce.addToCart({{ $product->id }}, 1, {{ $product->variants->first()?->id ?? 'null' }})"
                        class="flex-1 py-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-[#141D16] bg-white hover:bg-[#F4F6F1] rounded-full transition cursor-pointer">
                    + Add to Bag
                </button>
            @else
                <span class="flex-1 py-2 px-3 text-center text-[11px] font-semibold uppercase tracking-wider text-white/80">Sold Out</span>
            @endif
            <button type="button"
                    @click.prevent="$store.commerce.openQuickView('{{ $product->slug }}')"
                    title="Quick View"
                    class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="relative z-10 px-1.5 pb-1 space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            @if($product->primaryCategory)
                <span class="text-[10px] font-semibold uppercase tracking-[0.17em] theme-muted truncate">
                    {{ $product->primaryCategory->name }}
                </span>
            @else
                <span></span>
            @endif
            @if($product->rating_count > 0)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#EEF2EC] border border-[#DCE4D9] text-[#213224] text-[10px] font-bold shrink-0">
                    ★ {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>

        <h3 class="font-editorial text-lg sm:text-[19px] font-semibold leading-snug line-clamp-1">
            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-[var(--color-secondary)] transition-colors">{{ $product->name }}</a>
        </h3>

        <div class="flex items-center justify-between pt-0.5">
            <div class="flex items-baseline gap-2">
                <span class="font-bold text-[15px] text-[var(--color-primary)] dark:text-white">@money($product->effectivePrice())</span>
                @if($product->isOnSale())
                    <span class="text-xs line-through opacity-45">@money($product->regular_price)</span>
                @endif
            </div>
            <a href="{{ route('product.show', $product->slug) }}" class="text-[11px] font-semibold text-[#556157] group-hover:text-[#213224] transition">
                Details →
            </a>
        </div>
    </div>
</article>
