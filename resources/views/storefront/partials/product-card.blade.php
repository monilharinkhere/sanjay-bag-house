@php
    /** @var \App\Models\Product $product */
@endphp

<article class="vibrant-card spotlight-card reveal-up group relative flex flex-col justify-between p-3 sm:p-3.5">
    <div class="editorial-image-wrap aspect-[4/5] mb-3.5 shadow-inner">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full relative">
            <img src="{{ $product->primaryImageUrl() }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="zoom-on-hover w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-indigo-950/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </a>

        <!-- Vibrant Gradient Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none z-10">
            @if($product->isOnSale())
                <span class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white bg-gradient-to-r from-rose-500 via-orange-500 to-amber-500 rounded-full shadow-lg shadow-rose-500/30">
                    -{{ $product->discountPercent() }}% OFF
                </span>
            @endif
            @if($product->is_new)
                <span class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 rounded-full shadow-lg shadow-indigo-500/30">
                    ✦ New
                </span>
            @endif
        </div>

        <!-- Floating Wishlist Heart -->
        <button type="button"
                @click.prevent="$store.commerce.toggleWishlist({{ $product->id }})"
                aria-label="Toggle Wishlist"
                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 text-slate-900 hover:bg-gradient-to-br hover:from-rose-500 hover:to-orange-500 hover:text-white backdrop-blur-md shadow-md flex items-center justify-center hover:scale-110 transition-all duration-300 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
            </svg>
        </button>

        <!-- Frosted Slide-Up Quick Action Bar -->
        <div class="absolute inset-x-2.5 bottom-2.5 z-10 flex gap-2 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            @if($product->isInStock())
                <button type="button"
                        @click.prevent="$store.commerce.addToCart({{ $product->id }}, 1, {{ $product->variants->first()?->id ?? 'null' }})"
                        class="flex-1 py-2.5 px-3 text-[11px] font-bold uppercase tracking-wider text-white bg-gradient-to-r from-orange-500 via-rose-500 to-indigo-600 rounded-full shadow-lg shadow-rose-500/35 hover:brightness-110 transition cursor-pointer">
                    + Quick Add
                </button>
            @else
                <span class="flex-1 py-2.5 px-3 text-center text-[11px] font-bold uppercase tracking-wider bg-slate-900/85 text-white rounded-full">Sold Out</span>
            @endif
            <button type="button"
                    @click.prevent="$store.commerce.openQuickView('{{ $product->slug }}')"
                    title="Quick View"
                    class="px-3.5 py-2.5 text-[11px] font-bold bg-white/95 text-slate-900 rounded-full shadow-lg hover:bg-white transition cursor-pointer">
                Quick View
            </button>
        </div>
    </div>

    <div class="relative z-10 px-1 pb-1 space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            @if($product->primaryCategory)
                <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-[var(--color-accent)] truncate">
                    {{ $product->primaryCategory->name }}
                </span>
            @else
                <span></span>
            @endif
            @if($product->rating_count > 0)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-500/12 text-amber-600 text-[11px] font-bold shrink-0">
                    ★ {{ number_format((float) $product->rating_avg, 1) }}
                </span>
            @endif
        </div>

        <h3 class="font-semibold text-sm sm:text-[15px] leading-snug line-clamp-1">
            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-[var(--color-accent)] transition-colors">{{ $product->name }}</a>
        </h3>

        <div class="flex items-baseline gap-2 pt-0.5">
            <span class="font-extrabold text-base text-[var(--color-primary)] dark:text-white">@money($product->effectivePrice())</span>
            @if($product->isOnSale())
                <span class="text-xs line-through opacity-45">@money($product->regular_price)</span>
            @endif
        </div>
    </div>
</article>
