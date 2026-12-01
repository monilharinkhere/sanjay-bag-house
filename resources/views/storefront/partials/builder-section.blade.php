@php
    /** @var array $block */
    $sec = $block['section'];
    $c = $block['content'];
    $st = $block['style'];
    $ex = $block['extra'];
    $variant = $block['variant'] ?? $sec->layout_variant ?: 'default';

    $visClasses = [];
    if (($st['visible_mobile'] ?? true) === false) $visClasses[] = 'hidden sm:block';
    if (($st['visible_tablet'] ?? true) === false) $visClasses[] = 'sm:hidden lg:block';
    if (($st['visible_desktop'] ?? true) === false) $visClasses[] = 'lg:hidden';

    $inlineStyle = '';
    if (!empty($st['bg_color'])) $inlineStyle .= "background-color: {$st['bg_color']};";
    if (!empty($st['text_color'])) $inlineStyle .= "color: {$st['text_color']};";
    $padClass = $st['padding_y'] ?? 'py-16 lg:py-24';
@endphp

<section id="section-{{ $sec->id }}"
         data-section-type="{{ $sec->section_type }}"
         class="relative overflow-hidden {{ implode(' ', $visClasses) }} {{ in_array($sec->section_type, ['hero_fullscreen', 'hero_video']) ? '' : $padClass }}"
         style="{{ $inlineStyle }}">

    @if($sec->section_type === 'hero_fullscreen')
        <div class="relative min-h-[76vh] flex items-center {{ $variant === 'centered' ? 'justify-center text-center' : '' }} py-24"
             style="background: linear-gradient(135deg, #0b0f17 0%, #1c1917 55%, #292018 100%); color: #f8fafc;">
            @if(!empty($c['image_url']))
                <img src="{{ $c['image_url'] }}" alt="{{ $c['title'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-black/30"></div>
            @endif
            <div class="relative z-10 store-container">
                <div class="{{ $variant === 'centered' ? 'max-w-3xl mx-auto' : 'max-w-2xl' }} space-y-6">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full text-[11px] uppercase tracking-[0.22em] font-semibold border border-white/20 bg-white/10 backdrop-blur-xs">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h1 class="font-editorial text-4xl sm:text-6xl font-semibold tracking-tight leading-[1.08]">
                        {{ $c['title'] ?? '' }}
                    </h1>
                    @if(!empty($c['subtitle']))
                        <p class="text-base sm:text-lg text-white/80 leading-relaxed">{{ $c['subtitle'] }}</p>
                    @endif
                    <div class="flex flex-wrap gap-3.5 pt-2 {{ $variant === 'centered' ? 'justify-center' : '' }}">
                        @if(!empty($c['cta_text']))
                            <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 text-xs uppercase tracking-[0.14em] font-semibold text-slate-950 bg-white hover:bg-amber-100 transition" style="border-radius: var(--radius-btn);">
                                {{ $c['cta_text'] }}
                            </a>
                        @endif
                        @if(!empty($c['secondary_cta_text']))
                            <a href="{{ $c['secondary_cta_url'] ?? '/page/about-us' }}" class="px-7 py-3.5 text-xs uppercase tracking-[0.14em] font-semibold text-white border border-white/30 hover:bg-white/10 transition" style="border-radius: var(--radius-btn);">
                                {{ $c['secondary_cta_text'] }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_slider')
        @php $slides = $c['slides'] ?? []; @endphp
        <div x-data="{ active: 0 }" class="store-container">
            <div class="relative overflow-hidden bg-slate-950 text-white p-8 sm:p-16 min-h-[440px] flex items-center" style="border-radius: var(--radius-base);">
                @foreach($slides as $idx => $sl)
                    <div x-show="active === {{ $idx }}" class="max-w-2xl space-y-5">
                        <span class="text-xs uppercase tracking-[0.2em] text-amber-400 font-semibold">{{ $sl['eyebrow'] ?? '' }}</span>
                        <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $sl['title'] ?? '' }}</h2>
                        <p class="text-white/75 text-base">{{ $sl['subtitle'] ?? '' }}</p>
                        @if(!empty($sl['cta_text']))
                            <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="inline-block px-6 py-3 bg-white text-slate-950 text-xs font-semibold uppercase tracking-wider rounded-full">{{ $sl['cta_text'] }}</a>
                        @endif
                    </div>
                @endforeach
                @if(count($slides) > 1)
                    <div class="absolute bottom-6 right-8 flex gap-2">
                        @foreach($slides as $idx => $sl)
                            <button @click="active = {{ $idx }}" :class="active === {{ $idx }} ? 'w-8 bg-amber-400' : 'w-2.5 bg-white/40'" class="h-2.5 rounded-full transition-all cursor-pointer"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['hero_split', 'image_with_text']))
        <div class="store-container">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="{{ $variant === 'image_left' ? 'lg:order-2' : '' }} space-y-5">
                    @if(!empty($c['eyebrow']))
                        <div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-base theme-muted leading-relaxed">{{ $c['subtitle'] ?? $c['body'] ?? '' }}</p>
                    @if(!empty($c['cta_text']))
                        <div class="pt-2">
                            <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }}</a>
                        </div>
                    @endif
                </div>
                <div class="{{ $variant === 'image_left' ? 'lg:order-1' : '' }} aspect-[5/4] overflow-hidden theme-surface border theme-border">
                    @if(!empty($c['image_url']))
                        <img src="{{ $c['image_url'] }}" alt="{{ $c['title'] ?? '' }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-stone-900 to-stone-700 text-amber-200/80 p-10 text-center">
                            <span class="font-editorial text-2xl italic">{{ $siteSettings['store_name'] ?? 'Atelier Craftsmanship' }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_video')
        <div class="relative py-28 px-4 sm:px-6 lg:px-8 bg-slate-950 text-white text-center overflow-hidden">
            @if(!empty($c['video_url']))
                <video src="{{ $c['video_url'] }}" autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-45"></video>
            @endif
            <div class="relative z-10 max-w-3xl mx-auto space-y-5">
                <div class="text-xs uppercase tracking-[0.22em] text-amber-400">{{ $c['eyebrow'] ?? '' }}</div>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                <p class="text-base text-white/75">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 bg-white text-slate-950 text-xs font-bold uppercase tracking-wider rounded-full">{{ $c['cta_text'] }}</a>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'promo_banner')
        <div class="store-container">
            <div class="p-8 sm:p-10 border theme-border theme-surface flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="space-y-1.5 text-center lg:text-left">
                    @if(!empty($c['badge']))
                        <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-widest text-white rounded-full" style="background: var(--color-accent)">{{ $c['badge'] }}</span>
                    @endif
                    <h3 class="font-editorial text-xl sm:text-2xl font-semibold">{{ $c['title'] ?? '' }}</h3>
                    <p class="text-sm theme-muted">{{ $c['subtitle'] ?? '' }}</p>
                </div>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary shrink-0">{{ $c['cta_text'] }}</a>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['featured_products', 'trending_products', 'new_arrivals', 'best_sellers', 'product_carousel', 'product_grid']))
        @php $products = $ex['products'] ?? collect(); @endphp
        <div class="store-container space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold tracking-tight">{{ $c['title'] ?? '' }}</h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm theme-muted max-w-xl">{{ $c['subtitle'] }}</p>
                    @endif
                </div>
                <a href="{{ $c['cta_url'] ?? route('shop') }}" class="text-xs font-semibold uppercase tracking-widest hover:opacity-70">
                    {{ $c['cta_text'] ?? 'Explore All →' }}
                </a>
            </div>

            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 {{ $variant === 'grid_3' ? 'lg:grid-cols-3' : ($variant === 'compact_5' ? 'lg:grid-cols-5' : 'lg:grid-cols-4') }} gap-5 sm:gap-7">
                    @foreach($products as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="p-10 text-center border border-dashed theme-border text-sm theme-muted">
                    Catalog pieces appear here automatically once published in Admin → Products.
                </div>
            @endif
        </div>

    @elseif($sec->section_type === 'category_showcase')
        @php $cats = $ex['categories'] ?? collect(); @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($cats as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="group relative aspect-[4/5] overflow-hidden bg-stone-900 text-white p-6 flex flex-col justify-end"
                       style="border-radius: var(--radius-base);">
                        @if($cat->image_path)
                            <img src="{{ $cat->image_path }}" alt="{{ $cat->name }}" class="absolute inset-0 w-full h-full object-cover opacity-70 group-hover:scale-105 transition duration-700">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>
                        <div class="relative z-10">
                            <h3 class="font-editorial text-xl font-semibold">{{ $cat->name }}</h3>
                            <span class="text-xs text-white/75 group-hover:underline">Explore Department →</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-4 text-center text-sm theme-muted py-6">Add categories in Admin → Categories to populate this showcase.</div>
                @endforelse
            </div>
        </div>

    @elseif($sec->section_type === 'collection_grid')
        @php $cols = $ex['collections'] ?? collect(); @endphp
        <div class="store-container space-y-8">
            <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? 'Curated Capsules' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($cols as $col)
                    <a href="{{ route('collection.show', $col->slug) }}" class="p-8 border theme-border theme-surface hover:shadow-lg transition flex flex-col justify-between min-h-56">
                        <span class="text-[10px] uppercase tracking-widest theme-muted">Curated Capsule</span>
                        <div>
                            <h3 class="font-editorial text-2xl font-semibold mb-1">{{ $col->name }}</h3>
                            <p class="text-xs theme-muted line-clamp-2">{{ $col->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'bento_showcase')
        @php $tiles = $c['tiles'] ?? []; @endphp
        <div class="store-container space-y-10">
            <div class="max-w-2xl space-y-2">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($tiles as $tile)
                    <a href="{{ $tile['url'] ?? route('shop') }}"
                       class="{{ ($tile['span'] ?? '') === 'wide' ? 'md:col-span-2' : 'md:col-span-1' }} group relative overflow-hidden p-8 min-h-64 border theme-border theme-surface flex flex-col justify-between hover:shadow-xl transition">
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] theme-accent">{{ $tile['tag'] ?? '' }}</span>
                        <div class="space-y-2 max-w-md">
                            <h3 class="font-editorial text-2xl font-semibold">{{ $tile['title'] ?? '' }}</h3>
                            <p class="text-xs sm:text-sm theme-muted leading-relaxed">{{ $tile['desc'] ?? '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'brand_showcase')
        @php $brands = $ex['brands'] ?? collect(); @endphp
        <div class="store-container text-center space-y-6">
            <div class="text-xs uppercase tracking-[0.22em] theme-muted">{{ $c['title'] ?? 'House Labels' }}</div>
            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14">
                @foreach($brands as $b)
                    <span class="font-editorial text-xl sm:text-2xl font-semibold opacity-75 hover:opacity-100 transition">{{ $b->name }}</span>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'editorial_story')
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
            <p class="text-base sm:text-lg theme-muted leading-relaxed">{{ $c['body'] ?? '' }}</p>
            @if(!empty($c['signature']))
                <div class="pt-2 font-editorial text-base italic opacity-75">— {{ $c['signature'] }}</div>
            @endif
        </div>

    @elseif($sec->section_type === 'countdown_offer')
        @php
            $targetIso = $ex['flashSale']?->ends_at?->toIso8601String() ?? ($c['ends_at'] ?? now()->addDays(3)->toIso8601String());
        @endphp
        <div class="store-container">
            <div x-data="{
                    days: '00', hours: '00', mins: '00', secs: '00',
                    tick() {
                        const diff = Math.max(0, new Date('{{ $targetIso }}').getTime() - Date.now());
                        this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                        this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                        this.mins = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                        this.secs = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                    }
                 }"
                 x-init="tick(); setInterval(() => tick(), 1000)"
                 class="bg-slate-950 text-white p-8 sm:p-14 flex flex-col lg:flex-row items-center justify-between gap-8" style="border-radius: var(--radius-base);">
                <div class="space-y-3 max-w-xl text-center lg:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-amber-500 text-slate-950">{{ $c['discount_badge'] ?? 'LIMITED OFFER' }}</span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-sm text-white/75">{{ $c['subtitle'] ?? '' }}</p>
                </div>
                <div class="flex items-center gap-3 sm:gap-4">
                    @foreach(['days' => 'Days', 'hours' => 'Hours', 'mins' => 'Mins', 'secs' => 'Secs'] as $tk => $tl)
                        <div class="w-16 sm:w-20 py-3 rounded-xl bg-white/10 border border-white/15 text-center">
                            <div class="text-xl sm:text-2xl font-bold font-mono" x-text="{{ $tk }}">00</div>
                            <div class="text-[10px] uppercase tracking-wider text-white/60">{{ $tl }}</div>
                        </div>
                    @endforeach
                </div>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-6 py-3.5 bg-white text-slate-950 text-xs font-bold uppercase tracking-wider shrink-0" style="border-radius: var(--radius-btn);">{{ $c['cta_text'] }}</a>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['testimonials', 'customer_reviews']))
        @php
            $items = $sec->section_type === 'customer_reviews'
                ? collect($ex['reviews'] ?? [])->map(fn ($r) => ['quote' => $r->comment ?: $r->title, 'author' => $r->reviewer_name, 'role' => $r->product?->name ?? 'Verified Buyer', 'rating' => $r->rating])->all()
                : ($c['items'] ?? []);
        @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($items as $it)
                    <div class="p-7 border theme-border theme-surface flex flex-col justify-between gap-5">
                        <div class="space-y-3">
                            <div class="text-amber-500 text-xs">{{ str_repeat('★', (int) ($it['rating'] ?? 5)) }}</div>
                            <p class="text-sm leading-relaxed opacity-85">“{{ $it['quote'] ?? '' }}”</p>
                        </div>
                        <div>
                            <div class="font-semibold text-xs">{{ $it['author'] ?? '' }}</div>
                            <div class="text-[11px] theme-muted">{{ $it['role'] ?? '' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'faq_accordion')
        @php $faqs = $ex['faqs'] ?? collect(); @endphp
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8" x-data="{ openIdx: 0 }">
            <div class="text-center space-y-2">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? 'Frequently Asked Questions' }}</h2>
            </div>
            <div class="divide-y divide-[var(--color-border)] border-y theme-border">
                @foreach($faqs as $idx => $faq)
                    <div class="py-4">
                        <button type="button" @click="openIdx = openIdx === {{ $idx }} ? -1 : {{ $idx }}" class="w-full flex items-center justify-between text-left font-medium text-sm sm:text-base py-1 cursor-pointer">
                            <span>{{ $faq->question }}</span>
                            <span class="text-lg opacity-60" x-text="openIdx === {{ $idx }} ? '−' : '+'"></span>
                        </button>
                        <div x-cloak x-show="openIdx === {{ $idx }}" class="pt-2 text-sm theme-muted leading-relaxed">{{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'newsletter_signup')
        <div class="store-container">
            <div class="p-8 sm:p-14 border theme-border theme-surface text-center max-w-3xl mx-auto space-y-5">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold theme-accent">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm theme-muted max-w-lg mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto pt-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Enter your email address" class="flex-1 px-4 py-3 text-sm bg-transparent border theme-border focus:outline-none">
                    <button type="submit" class="btn-luxury-primary">{{ $c['button_text'] ?? 'Subscribe' }}</button>
                </form>
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['trust_badges', 'service_highlights']))
        <div class="store-container space-y-8">
            @if(!empty($c['title']))
                <h2 class="font-editorial text-center text-2xl sm:text-3xl font-semibold">{{ $c['title'] }}</h2>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(($c['items'] ?? []) as $item)
                    <div class="p-6 border theme-border theme-surface space-y-2">
                        <div class="w-8 h-0.5 mb-3" style="background: var(--color-accent)"></div>
                        <h3 class="font-semibold text-sm">{{ $item['title'] ?? '' }}</h3>
                        <p class="text-xs theme-muted leading-relaxed">{{ $item['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'instagram_gallery')
        <div class="store-container space-y-8">
            <div class="flex items-end justify-between">
                <div>
                    <div class="text-xs uppercase tracking-[0.2em] theme-accent">{{ $c['eyebrow'] ?? 'Lookbook' }}</div>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                </div>
                <span class="text-xs font-mono theme-muted">{{ $c['handle'] ?? '' }}</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach(($c['items'] ?? []) as $ig)
                    <a href="{{ $ig['link'] ?? route('shop') }}" class="group aspect-square overflow-hidden bg-stone-900 text-white p-5 flex items-end relative" style="border-radius: var(--radius-base);">
                        @if(!empty($ig['image_url']))
                            <img src="{{ $ig['image_url'] }}" alt="{{ $ig['caption'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:scale-105 transition">
                        @endif
                        <span class="relative z-10 text-xs font-medium">{{ $ig['caption'] ?? '' }}</span>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'custom_content')
        <div class="{{ $variant === 'full_bleed' ? 'w-full' : 'store-container' }}">
            {!! $c['html'] ?? '' !!}
        </div>

    @elseif($sec->section_type === 'call_to_action')
        <div class="store-container">
            <div class="bg-slate-950 text-white p-10 sm:p-16 text-center space-y-5" style="border-radius: var(--radius-base);">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] text-amber-400">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-white/75 max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 bg-white text-slate-950 text-xs font-bold uppercase tracking-wider" style="border-radius: var(--radius-btn);">{{ $c['cta_text'] }}</a>
                    @endif
                    @if(!empty($c['secondary_cta_text']))
                        <a href="{{ $c['secondary_cta_url'] ?? route('contact') }}" class="px-7 py-3.5 border border-white/30 text-white text-xs font-bold uppercase tracking-wider" style="border-radius: var(--radius-btn);">{{ $c['secondary_cta_text'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</section>
