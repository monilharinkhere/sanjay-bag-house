@php
    /** @var \App\Models\Product $product */
    $cardStyle = $activeTheme['tokens']['product_card_style'] ?? 'editorial';
@endphp

<article class="group relative flex flex-col justify-between transition-all duration-300 {{ $cardStyle === 'framed' ? 'border theme-border p-3 theme-surface' : ($cardStyle === 'elevated' ? 'theme-surface p-3 shadow-md' : '') }}"
         style="border-radius: var(--radius-base);">
    <div class="editorial-image-wrap aspect-[4/5] mb-3.5">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->primaryImageUrl() }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="zoom-on-hover w-full h-full object-cover">
        </a>

        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none">
            @if($product->isOnSale())
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-white bg-rose-600 rounded-full">
                    -{{ $product->discountPercentage() }}%
                </span>
            @endif
            @if($product->is_new)
                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-white rounded-full" style="background: var(--color-accent)">
                    New
                </span>
            @endif
        </div>

        <button type="button"
                @click.prevent="$store.commerce.toggleWishlist({{ $product->id }})"
                aria-label="Toggle Wishlist"
                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 text-slate-900 backdrop-blur-xs shadow-sm flex items-center justify-center opacity-90 hover:scale-110 transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
            </svg>
        </button>

        <div class="absolute inset-x-3 bottom-3 flex gap-2 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            @if($product->inStock())
                <button type="button"
                        @click.prevent="$store.commerce.addToCart({{ $product->id }}, 1, {{ $product->variants->first()?->id ?? 'null' }})"
                        class="flex-1 py-2.5 px-3 text-xs font-semibold text-white shadow-md backdrop-blur-xs transition cursor-pointer"
                        style="background: var(--color-primary); border-radius: var(--radius-btn);">
                    + Quick Add
                </button>
            @else
                <span class="flex-1 py-2.5 px-3 text-center text-xs font-semibold bg-slate-900/80 text-white rounded-xs">Sold Out</span>
            @endif
            <button type="button"
                    @click.prevent="$store.commerce.openQuickView('{{ $product->slug }}')"
                    title="Quick View"
                    class="px-3 py-2.5 text-xs font-semibold bg-white/95 text-slate-900 shadow-md hover:bg-white transition cursor-pointer"
                    style="border-radius: var(--radius-btn);">
                Quick View
            </button>
        </div>
    </div>

    <div class="space-y-1">
        @if($product->primaryCategory)
            <div class="text-[11px] uppercase tracking-widest theme-muted">{{ $product->primaryCategory->name }}</div>
        @endif
        <h3 class="font-medium text-sm leading-snug">
            <a href="{{ route('product.show', $product->slug) }}" class="hover:opacity-75 transition">{{ $product->name }}</a>
        </h3>
        <div class="flex items-center justify-between pt-0.5">
            <div class="flex items-baseline gap-2">
                <span class="font-semibold text-sm">@money($product->effectivePrice())</span>
                @if($product->isOnSale())
                    <span class="text-xs line-through opacity-45">@money($product->regular_price)</span>
                @endif
            </div>
            @if($product->rating_count > 0)
                <span class="text-[11px] opacity-70">★ {{ number_format((float) $product->rating_avg, 1) }}</span>
            @endif
        </div>
    </div>
</article>
