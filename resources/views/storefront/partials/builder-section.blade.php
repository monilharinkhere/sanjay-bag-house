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
        @php
            $heroImg = !empty($c['image_url']) ? $c['image_url'] : '/demo-assets/atelier-hero.jpg';
        @endphp
        <div class="relative min-h-[82vh] flex flex-col justify-between overflow-hidden"
             style="background: radial-gradient(circle at 82% 24%, rgba(234, 88, 12, 0.36) 0%, transparent 44%), radial-gradient(circle at 18% 18%, rgba(124, 58, 237, 0.42) 0%, transparent 48%), linear-gradient(135deg, #0D0B21 0%, #1D1646 52%, #2E142C 100%); color: #F8FAFC;">

            <!-- Animated Floating Aurora Glow Orbs -->
            <div class="pointer-events-none absolute -top-20 -left-20 w-96 h-96 rounded-full bg-fuchsia-600/25 blur-3xl orb-float"></div>
            <div class="pointer-events-none absolute top-1/3 right-10 w-[28rem] h-[28rem] rounded-full bg-orange-500/25 blur-3xl orb-float-delayed"></div>

            <div class="relative z-10 store-container py-16 lg:py-24 flex-1 flex items-center">
                @if($variant === 'centered')
                    <div class="max-w-3xl mx-auto text-center space-y-7 reveal-up">
                        @if(!empty($c['eyebrow']))
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] uppercase tracking-[0.22em] font-bold border border-white/20 bg-white/10 backdrop-blur-md text-amber-300">
                                <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                                {{ $c['eyebrow'] }}
                            </span>
                        @endif
                        <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.04]">
                            {{ $c['title'] ?? '' }}
                        </h1>
                        @if(!empty($c['subtitle']))
                            <p class="text-base sm:text-lg text-indigo-100/85 leading-relaxed max-w-2xl mx-auto">{{ $c['subtitle'] }}</p>
                        @endif
                        <div class="flex flex-wrap justify-center gap-4 pt-2">
                            @if(!empty($c['cta_text']))
                                <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }} →</a>
                            @endif
                            @if(!empty($c['secondary_cta_text']))
                                <a href="{{ $c['secondary_cta_url'] ?? '/page/about-us' }}" class="px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.14em] font-bold text-white border border-white/25 bg-white/10 hover:bg-white/20 backdrop-blur-md transition">
                                    {{ $c['secondary_cta_text'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center w-full">
                        <!-- Left Editorial Pitch -->
                        <div class="lg:col-span-6 space-y-6 reveal-up">
                            @if(!empty($c['eyebrow']))
                                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] uppercase tracking-[0.22em] font-bold border border-amber-300/30 bg-white/10 backdrop-blur-md text-amber-300 shadow-lg">
                                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-orange-400 to-rose-500 animate-pulse"></span>
                                    {{ $c['eyebrow'] }}
                                </span>
                            @endif

                            <h1 class="font-editorial text-4xl sm:text-6xl lg:text-[4.15rem] font-bold tracking-tight leading-[1.05]">
                                <span class="text-white">{{ $c['title'] ?? 'Engineered for Remarkable Journeys' }}</span>
                            </h1>

                            @if(!empty($c['subtitle']))
                                <p class="text-base sm:text-lg text-indigo-100/85 leading-relaxed max-w-xl">
                                    {{ $c['subtitle'] }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-4 pt-2">
                                @if(!empty($c['cta_text']))
                                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">
                                        <span>{{ $c['cta_text'] }}</span>
                                        <span>→</span>
                                    </a>
                                @endif
                                @if(!empty($c['secondary_cta_text']))
                                    <a href="{{ $c['secondary_cta_url'] ?? '/page/about-us' }}"
                                       class="px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.14em] font-bold text-white border border-white/25 bg-white/10 hover:bg-white/20 backdrop-blur-md transition">
                                        {{ $c['secondary_cta_text'] }}
                                    </a>
                                @endif
                            </div>

                            <!-- Live Atelier Highlight Pills -->
                            <div class="grid grid-cols-3 gap-3 pt-5 border-t border-white/15 max-w-lg">
                                <div>
                                    <div class="text-xl sm:text-2xl font-extrabold text-gradient-vibrant">100%</div>
                                    <div class="text-[11px] text-indigo-200/75">Full-Grain Hide</div>
                                </div>
                                <div>
                                    <div class="text-xl sm:text-2xl font-extrabold text-amber-300">4.9 ★</div>
                                    <div class="text-[11px] text-indigo-200/75">Collector Rating</div>
                                </div>
                                <div>
                                    <div class="text-xl sm:text-2xl font-extrabold text-rose-300">5-Yr</div>
                                    <div class="text-[11px] text-indigo-200/75">Atelier Warranty</div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Framed Vibrant Studio Campaign Visual + Floating Glass Badges -->
                        <div class="lg:col-span-6 relative reveal-up">
                            <div class="relative p-2 rounded-3xl bg-gradient-to-br from-orange-400/60 via-fuchsia-500/45 to-indigo-500/60 shadow-2xl shadow-black/50 group">
                                <div class="overflow-hidden rounded-[20px] aspect-[16/11] bg-slate-950">
                                    <img src="{{ $heroImg }}"
                                         alt="{{ $c['title'] ?? 'Sanjay Bag House' }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                </div>

                                <!-- Floating Glass Pill Top-Right -->
                                <div class="hidden sm:flex items-center gap-2.5 absolute -top-4 right-5 px-4 py-2.5 rounded-2xl bg-slate-950/80 border border-white/20 backdrop-blur-xl shadow-xl">
                                    <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-500 to-rose-600 flex items-center justify-center text-white font-bold text-xs">✦</span>
                                    <div class="text-left">
                                        <div class="text-[10px] uppercase tracking-wider text-amber-300 font-bold">Handcrafted Studio</div>
                                        <div class="text-xs font-semibold text-white">Tuscan Hide & Hinomoto 360°</div>
                                    </div>
                                </div>

                                <!-- Floating Offer Pill Bottom-Left -->
                                <a href="{{ route('shop') }}" class="hidden sm:flex items-center gap-3 absolute -bottom-4 left-5 px-4 py-2.5 rounded-2xl bg-white/95 text-slate-950 border border-amber-200 shadow-xl hover:scale-105 transition">
                                    <span class="px-2.5 py-1 rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-[10px] font-extrabold uppercase">ATELIER10</span>
                                    <span class="text-xs font-bold">10% Privilege on First Order →</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Vibrant Infinite Kinetic Marquee Ribbon -->
            <div class="relative z-10 border-t border-white/15 bg-black/30 backdrop-blur-md py-3 overflow-hidden">
                <div class="marquee-track text-[11px] uppercase tracking-[0.22em] font-bold text-indigo-100/90">
                    @for($m = 0; $m < 2; $m++)
                        <div class="flex items-center gap-8 px-4">
                            <span class="flex items-center gap-2"><span class="text-orange-400">✦</span> Full-Grain Vegetable-Tanned Leather</span>
                            <span class="flex items-center gap-2"><span class="text-fuchsia-400">✦</span> Whisper-Quiet 360° Hinomoto Spinners</span>
                            <span class="flex items-center gap-2"><span class="text-amber-300">✦</span> Complimentary Gold-Foil Monogramming</span>
                            <span class="flex items-center gap-2"><span class="text-sky-400">✦</span> Insured Express Pan-India Delivery</span>
                            <span class="flex items-center gap-2"><span class="text-rose-400">✦</span> 5-Year Craftsmanship & Hardware Warranty</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_slider')
        @php $slides = $c['slides'] ?? []; @endphp
        <div x-data="{ active: 0 }" class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl text-white p-8 sm:p-16 min-h-[460px] flex items-center shadow-2xl"
                 style="background: linear-gradient(135deg, #141036 0%, #3B165E 52%, #9A3412 100%);">
                @foreach($slides as $idx => $sl)
                    <div x-show="active === {{ $idx }}" class="relative z-10 max-w-2xl space-y-5">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 text-xs uppercase tracking-[0.2em] text-amber-300 font-bold">{{ $sl['eyebrow'] ?? '' }}</span>
                        <h2 class="font-editorial text-3xl sm:text-5xl font-bold leading-tight">{{ $sl['title'] ?? '' }}</h2>
                        <p class="text-white/80 text-base">{{ $sl['subtitle'] ?? '' }}</p>
                        @if(!empty($sl['cta_text']))
                            <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $sl['cta_text'] }}</a>
                        @endif
                    </div>
                @endforeach
                @if(count($slides) > 1)
                    <div class="absolute bottom-6 right-8 z-10 flex gap-2">
                        @foreach($slides as $idx => $sl)
                            <button @click="active = {{ $idx }}" :class="active === {{ $idx }} ? 'w-9 bg-gradient-to-r from-orange-400 to-rose-500' : 'w-2.5 bg-white/40'" class="h-2.5 rounded-full transition-all cursor-pointer"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['hero_split', 'image_with_text']))
        <div class="store-container reveal-up">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="{{ $variant === 'image_left' ? 'lg:order-2' : '' }} space-y-5">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full bg-orange-500/12 text-xs uppercase tracking-[0.2em] font-bold text-[var(--color-accent)]">{{ $c['eyebrow'] }}</span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-bold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-base theme-muted leading-relaxed">{{ $c['subtitle'] ?? $c['body'] ?? '' }}</p>
                    @if(!empty($c['cta_text']))
                        <div class="pt-2">
                            <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }} →</a>
                        </div>
                    @endif
                </div>
                <div class="{{ $variant === 'image_left' ? 'lg:order-1' : '' }} p-2 rounded-3xl bg-gradient-to-br from-orange-500/30 via-fuchsia-500/25 to-indigo-600/30 shadow-xl">
                    <div class="aspect-[5/4] overflow-hidden rounded-2xl theme-surface">
                        @if(!empty($c['image_url']))
                            <img src="{{ $c['image_url'] }}" alt="{{ $c['title'] ?? '' }}" class="w-full h-full object-cover hover:scale-105 transition duration-700">
                        @else
                            <img src="/demo-assets/duffel-espresso.jpg" alt="{{ $c['title'] ?? '' }}" class="w-full h-full object-cover hover:scale-105 transition duration-700">
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_video')
        <div class="relative py-28 px-4 sm:px-6 lg:px-8 text-white text-center overflow-hidden"
             style="background: linear-gradient(135deg, #0D0B21 0%, #311042 50%, #7C2D12 100%);">
            @if(!empty($c['video_url']))
                <video src="{{ $c['video_url'] }}" autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-45"></video>
            @endif
            <div class="relative z-10 max-w-3xl mx-auto space-y-5 reveal-up">
                <div class="text-xs uppercase tracking-[0.22em] text-amber-300 font-bold">{{ $c['eyebrow'] ?? '' }}</div>
                <h2 class="font-editorial text-4xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
                <p class="text-base text-white/80">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }}</a>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'promo_banner')
        <div class="store-container reveal-up">
            <div class="p-8 sm:p-10 rounded-3xl text-white flex flex-col lg:flex-row items-center justify-between gap-6 shadow-xl"
                 style="background: linear-gradient(120deg, #1E1B4B 0%, #6D28D9 50%, #EA580C 100%);">
                <div class="space-y-2 text-center lg:text-left">
                    @if(!empty($c['badge']))
                        <span class="inline-block px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest bg-amber-300 text-slate-950 rounded-full">{{ $c['badge'] }}</span>
                    @endif
                    <h3 class="font-editorial text-2xl sm:text-3xl font-bold">{{ $c['title'] ?? '' }}</h3>
                    <p class="text-sm text-indigo-100/85">{{ $c['subtitle'] ?? '' }}</p>
                </div>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 rounded-full bg-white text-slate-950 text-xs font-extrabold uppercase tracking-wider shadow-lg hover:scale-105 transition shrink-0">{{ $c['cta_text'] }} →</a>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['featured_products', 'trending_products', 'new_arrivals', 'best_sellers', 'product_carousel', 'product_grid']))
        @php $products = $ex['products'] ?? collect(); @endphp
        <div class="store-container space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-orange-500/12 to-indigo-500/12 text-[11px] uppercase tracking-[0.2em] font-extrabold text-[var(--color-accent)]">
                            ✦ {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-bold tracking-tight">{{ $c['title'] ?? '' }}</h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm sm:text-base theme-muted max-w-xl">{{ $c['subtitle'] }}</p>
                    @endif
                </div>
                <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-outline !py-2.5 !px-5 !text-xs self-start sm:self-auto">
                    {{ $c['cta_text'] ?? 'Explore All' }} →
                </a>
            </div>

            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 {{ $variant === 'grid_3' ? 'lg:grid-cols-3' : ($variant === 'compact_5' ? 'lg:grid-cols-5' : 'lg:grid-cols-4') }} gap-5 sm:gap-7">
                    @foreach($products as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="p-10 text-center rounded-2xl border border-dashed theme-border text-sm theme-muted">
                    Catalog pieces appear here automatically once published in Admin → Products.
                </div>
            @endif
        </div>

    @elseif($sec->section_type === 'category_showcase')
        @php
            $cats = $ex['categories'] ?? collect();
            $catOverlays = [
                'from-indigo-950/90 via-indigo-900/35 to-transparent',
                'from-rose-950/90 via-orange-900/30 to-transparent',
                'from-emerald-950/90 via-teal-900/30 to-transparent',
                'from-purple-950/90 via-fuchsia-900/30 to-transparent',
            ];
        @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-indigo-500/10 text-[11px] uppercase tracking-[0.22em] font-extrabold text-[var(--color-secondary)]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @forelse($cats as $idx => $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="reveal-up group relative aspect-[4/5] overflow-hidden rounded-3xl bg-slate-950 text-white p-6 flex flex-col justify-between shadow-xl hover:-translate-y-2 transition-all duration-500">
                        @if($cat->image_path)
                            <img src="{{ $cat->image_path }}" alt="{{ $cat->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t {{ $catOverlays[$idx % count($catOverlays)] }}"></div>

                        <div class="relative z-10 flex justify-end">
                            <span class="w-9 h-9 rounded-full bg-white/20 backdrop-blur-md border border-white/25 flex items-center justify-center text-xs font-bold group-hover:bg-gradient-to-r group-hover:from-orange-500 group-hover:to-rose-500 transition">
                                ↗
                            </span>
                        </div>

                        <div class="relative z-10 space-y-1.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 backdrop-blur-xs text-[10px] font-bold uppercase tracking-widest text-amber-200">
                                Signature Edit
                            </span>
                            <h3 class="font-editorial text-2xl sm:text-[1.65rem] font-bold leading-tight">{{ $cat->name }}</h3>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/85 group-hover:text-amber-300 group-hover:translate-x-1 transition-all">
                                Explore Department →
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-4 text-center text-sm theme-muted py-6">Add categories in Admin → Categories to populate this showcase.</div>
                @endforelse
            </div>
        </div>

    @elseif($sec->section_type === 'collection_grid')
        @php
            $cols = $ex['collections'] ?? collect();
            $colThemes = [
                'background: linear-gradient(135deg, #1E1B4B 0%, #4338CA 100%); color: #FFFFFF;',
                'background: linear-gradient(135deg, #9A3412 0%, #EA580C 100%); color: #FFFFFF;',
                'background: linear-gradient(135deg, #064E3B 0%, #0D9488 100%); color: #FFFFFF;',
            ];
        @endphp
        <div class="store-container space-y-8">
            <h2 class="font-editorial text-3xl sm:text-5xl font-bold reveal-up">{{ $c['title'] ?? 'Curated Capsules' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($cols as $idx => $col)
                    <a href="{{ route('collection.show', $col->slug) }}"
                       style="{{ $colThemes[$idx % count($colThemes)] }}"
                       class="reveal-up p-8 rounded-3xl shadow-xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between min-h-60">
                        <span class="inline-block self-start px-3 py-1 rounded-full bg-white/20 backdrop-blur-xs text-[10px] font-bold uppercase tracking-widest">Curated Capsule</span>
                        <div class="space-y-1.5">
                            <h3 class="font-editorial text-2xl sm:text-3xl font-bold">{{ $col->name }}</h3>
                            <p class="text-xs sm:text-sm text-white/85 line-clamp-2">{{ $col->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'bento_showcase')
        @php
            $tiles = $c['tiles'] ?? [];
            $bentoStyles = [
                ['bg' => 'linear-gradient(135deg, #17123A 0%, #4C1D95 55%, #7C3AED 100%)', 'dark' => true, 'pill' => 'bg-amber-400 text-slate-950'],
                ['bg' => 'linear-gradient(135deg, #FFF1E6 0%, #FFE4D6 100%)', 'dark' => false, 'pill' => 'bg-orange-600 text-white'],
                ['bg' => 'linear-gradient(135deg, #064E3B 0%, #0F766E 100%)', 'dark' => true, 'pill' => 'bg-emerald-300 text-slate-950'],
                ['bg' => 'linear-gradient(135deg, #EEF2FF 0%, #FCE7F3 100%)', 'dark' => false, 'pill' => 'bg-indigo-600 text-white'],
            ];
        @endphp
        <div class="store-container space-y-10">
            <div class="max-w-2xl space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-orange-500/12 text-[11px] uppercase tracking-[0.2em] font-extrabold text-[var(--color-accent)]">
                        ✦ {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                @foreach($tiles as $idx => $tile)
                    @php $bs = $bentoStyles[$idx % count($bentoStyles)]; @endphp
                    <a href="{{ $tile['url'] ?? route('shop') }}"
                       style="background: {{ $bs['bg'] }};"
                       class="{{ ($tile['span'] ?? '') === 'wide' ? 'md:col-span-2' : 'md:col-span-1' }} reveal-up spotlight-card group relative overflow-hidden p-8 sm:p-9 min-h-64 rounded-3xl border {{ $bs['dark'] ? 'border-white/15 text-white' : 'border-orange-200/70 text-slate-950' }} flex flex-col justify-between shadow-xl hover:-translate-y-2 transition-all duration-400">
                        <div class="pointer-events-none absolute -right-12 -top-12 w-44 h-44 rounded-full {{ $bs['dark'] ? 'bg-orange-400/20' : 'bg-fuchsia-400/20' }} blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            @if(!empty($tile['tag']))
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-[0.18em] {{ $bs['pill'] }}">
                                    {{ $tile['tag'] }}
                                </span>
                            @else
                                <span></span>
                            @endif
                            <span class="w-9 h-9 rounded-full {{ $bs['dark'] ? 'bg-white/15 text-white' : 'bg-slate-950/10 text-slate-900' }} flex items-center justify-center font-bold group-hover:rotate-45 transition-transform">↗</span>
                        </div>

                        <div class="relative z-10 space-y-2 max-w-lg pt-6">
                            <h3 class="font-editorial text-2xl sm:text-3xl font-bold leading-tight">{{ $tile['title'] ?? '' }}</h3>
                            <p class="text-xs sm:text-sm {{ $bs['dark'] ? 'text-white/80' : 'text-slate-700' }} leading-relaxed">{{ $tile['desc'] ?? '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'brand_showcase')
        @php $brands = $ex['brands'] ?? collect(); @endphp
        <div class="store-container text-center space-y-6 reveal-up">
            <div class="text-xs uppercase tracking-[0.22em] font-bold text-[var(--color-accent)]">{{ $c['title'] ?? 'House Labels' }}</div>
            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14">
                @foreach($brands as $b)
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-gradient-royal">{{ $b->name }}</span>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'editorial_story')
        <div class="store-container reveal-up">
            <div class="relative overflow-hidden max-w-5xl mx-auto px-6 sm:px-14 py-14 sm:py-18 rounded-3xl border border-orange-200/70 text-center space-y-6 shadow-xl"
                 style="background: radial-gradient(circle at top right, rgba(234, 88, 12, 0.14), transparent 52%), radial-gradient(circle at bottom left, rgba(79, 70, 229, 0.12), transparent 52%), var(--color-surface);">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-orange-500/15 to-indigo-500/15 text-xs uppercase tracking-[0.22em] font-extrabold text-[var(--color-accent)]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold leading-tight max-w-3xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <div class="w-20 h-1 mx-auto rounded-full bg-gradient-to-r from-orange-500 via-rose-500 to-indigo-600"></div>
                <p class="text-base sm:text-lg theme-muted leading-relaxed max-w-3xl mx-auto">{{ $c['body'] ?? '' }}</p>
                @if(!empty($c['signature']))
                    <div class="pt-2 font-editorial text-lg italic font-semibold text-[var(--color-primary)] dark:text-amber-300">— {{ $c['signature'] }}</div>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'countdown_offer')
        @php
            $targetIso = $ex['flashSale']?->ends_at?->toIso8601String() ?? ($c['ends_at'] ?? now()->addDays(3)->toIso8601String());
        @endphp
        <div class="store-container reveal-up">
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
                 style="background: radial-gradient(circle at 85% 20%, rgba(251, 146, 60, 0.38), transparent 45%), linear-gradient(125deg, #130F33 0%, #4C1D95 52%, #C2410C 100%);"
                 class="relative overflow-hidden rounded-3xl text-white p-8 sm:p-14 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-2xl">
                <div class="pointer-events-none absolute -bottom-20 -left-16 w-72 h-72 rounded-full bg-fuchsia-500/25 blur-3xl"></div>

                <div class="relative z-10 space-y-3 max-w-xl text-center lg:text-left">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-gradient-to-r from-amber-300 to-orange-400 text-slate-950 shadow-md">
                        ⚡ {{ $c['discount_badge'] ?? 'LIMITED PRIVILEGE' }}
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-sm sm:text-base text-indigo-100/85">{{ $c['subtitle'] ?? '' }}</p>
                </div>

                <div class="relative z-10 flex items-center gap-3 sm:gap-4">
                    @foreach(['days' => 'Days', 'hours' => 'Hours', 'mins' => 'Mins', 'secs' => 'Secs'] as $tk => $tl)
                        <div class="w-16 sm:w-20 py-3.5 rounded-2xl bg-white/12 backdrop-blur-md border border-white/25 text-center shadow-lg">
                            <div class="text-xl sm:text-3xl font-extrabold font-mono text-amber-300" x-text="{{ $tk }}">00</div>
                            <div class="text-[10px] uppercase tracking-widest text-white/75 font-semibold">{{ $tl }}</div>
                        </div>
                    @endforeach
                </div>

                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}"
                       class="relative z-10 px-7 py-4 rounded-full bg-white text-slate-950 text-xs font-extrabold uppercase tracking-wider shadow-xl hover:bg-amber-200 hover:scale-105 transition shrink-0">
                        {{ $c['cta_text'] }} →
                    </a>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['testimonials', 'customer_reviews']))
        @php
            $items = $sec->section_type === 'customer_reviews'
                ? collect($ex['reviews'] ?? [])->map(fn ($r) => ['quote' => $r->comment ?: $r->title, 'author' => $r->reviewer_name, 'role' => $r->product?->name ?? 'Verified Buyer', 'rating' => $r->rating])->all()
                : ($c['items'] ?? []);
            $avatarGrads = [
                'from-orange-500 to-rose-500',
                'from-indigo-600 to-violet-600',
                'from-emerald-500 to-teal-600',
            ];
        @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-amber-500/15 text-[11px] uppercase tracking-[0.2em] font-extrabold text-[var(--color-accent)]">
                        ★ {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($items as $idx => $it)
                    <div class="vibrant-card spotlight-card reveal-up p-7 sm:p-8 flex flex-col justify-between gap-6">
                        <div class="space-y-4 relative z-10">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full bg-amber-400/15 text-amber-500 text-xs font-bold tracking-wider">
                                    {{ str_repeat('★', (int) ($it['rating'] ?? 5)) }}
                                </span>
                                <span class="font-editorial text-4xl leading-none text-[var(--color-accent)] opacity-35">“</span>
                            </div>
                            <p class="text-sm sm:text-[15px] leading-relaxed opacity-90">“{{ $it['quote'] ?? '' }}”</p>
                        </div>
                        <div class="relative z-10 flex items-center gap-3 pt-4 border-t theme-border">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $avatarGrads[$idx % count($avatarGrads)] }} text-white font-bold text-xs flex items-center justify-center shadow-md">
                                {{ strtoupper(substr($it['author'] ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-xs sm:text-sm">{{ $it['author'] ?? '' }}</div>
                                <div class="text-[11px] theme-muted">{{ $it['role'] ?? '' }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'faq_accordion')
        @php $faqs = $ex['faqs'] ?? collect(); @endphp
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 reveal-up" x-data="{ openIdx: 0 }">
            <div class="text-center space-y-2">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-bold text-[var(--color-accent)]">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? 'Frequently Asked Questions' }}</h2>
            </div>
            <div class="space-y-3">
                @foreach($faqs as $idx => $faq)
                    <div class="vibrant-card px-6 py-4">
                        <button type="button" @click="openIdx = openIdx === {{ $idx }} ? -1 : {{ $idx }}" class="w-full flex items-center justify-between text-left font-semibold text-sm sm:text-base py-1 cursor-pointer">
                            <span>{{ $faq->question }}</span>
                            <span class="w-7 h-7 rounded-full bg-[var(--color-surface-alt)] flex items-center justify-center text-sm font-bold text-[var(--color-accent)]" x-text="openIdx === {{ $idx }} ? '−' : '+'"></span>
                        </button>
                        <div x-cloak x-show="openIdx === {{ $idx }}" class="pt-3 text-sm theme-muted leading-relaxed">{{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'newsletter_signup')
        <div class="store-container reveal-up">
            <div class="relative overflow-hidden p-8 sm:p-14 rounded-3xl text-white text-center max-w-4xl mx-auto space-y-5 shadow-2xl"
                 style="background: radial-gradient(circle at top left, rgba(234, 88, 12, 0.35), transparent 48%), linear-gradient(135deg, #16123B 0%, #3730A3 55%, #831843 100%);">
                <div class="pointer-events-none absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-amber-400/20 blur-3xl"></div>
                @if(!empty($c['eyebrow']))<div class="relative z-10 text-xs uppercase tracking-[0.22em] font-extrabold text-amber-300">✦ {{ $c['eyebrow'] }}</div>@endif
                <h2 class="relative z-10 font-editorial text-3xl sm:text-5xl font-bold">{{ $c['title'] ?? '' }}</h2>
                <p class="relative z-10 text-sm sm:text-base text-indigo-100/85 max-w-lg mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="relative z-10 flex flex-col sm:flex-row gap-3 max-w-lg mx-auto pt-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Enter your email address"
                           class="flex-1 px-5 py-3.5 rounded-full text-sm bg-white/15 border border-white/25 text-white placeholder-indigo-100/60 backdrop-blur-md focus:outline-none focus:border-amber-300">
                    <button type="submit" class="btn-luxury-primary shrink-0">{{ $c['button_text'] ?? 'Subscribe' }} →</button>
                </form>
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['trust_badges', 'service_highlights']))
        @php
            $pillarColors = [
                ['grad' => 'from-orange-500 to-rose-500', 'icon' => '✦'],
                ['grad' => 'from-indigo-600 to-violet-600', 'icon' => '◈'],
                ['grad' => 'from-emerald-500 to-teal-600', 'icon' => '♛'],
                ['grad' => 'from-amber-500 to-orange-600', 'icon' => '⚡'],
            ];
        @endphp
        <div class="store-container space-y-8">
            @if(!empty($c['title']))
                <h2 class="font-editorial text-center text-3xl sm:text-4xl font-bold reveal-up">{{ $c['title'] }}</h2>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(($c['items'] ?? []) as $idx => $item)
                    @php $pc = $pillarColors[$idx % count($pillarColors)]; @endphp
                    <div class="vibrant-card spotlight-card reveal-up p-6 sm:p-7 space-y-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $pc['grad'] }} text-white font-bold text-base flex items-center justify-center shadow-lg">
                            {{ $pc['icon'] }}
                        </div>
                        <h3 class="font-bold text-base">{{ $item['title'] ?? '' }}</h3>
                        <p class="text-xs sm:text-sm theme-muted leading-relaxed">{{ $item['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'instagram_gallery')
        @php
            $fallbackPhotos = ['/demo-assets/briefcase-cognac.jpg', '/demo-assets/cabin-roller-obsidian.jpg', '/demo-assets/tote-sand.jpg', '/demo-assets/backpack-olive.jpg'];
        @endphp
        <div class="store-container space-y-8">
            <div class="flex items-end justify-between reveal-up">
                <div>
                    <div class="text-xs uppercase tracking-[0.2em] font-extrabold text-[var(--color-accent)]">{{ $c['eyebrow'] ?? 'Lookbook' }}</div>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-bold">{{ $c['title'] ?? '' }}</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-gradient-to-r from-fuchsia-500/12 to-orange-500/12 text-xs font-bold text-[var(--color-accent)]">{{ $c['handle'] ?? '@sanjaybaghouse' }}</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach(($c['items'] ?? []) as $idx => $ig)
                    @php $igImg = !empty($ig['image_url']) ? $ig['image_url'] : $fallbackPhotos[$idx % count($fallbackPhotos)]; @endphp
                    <a href="{{ $ig['link'] ?? route('shop') }}" class="reveal-up group aspect-square overflow-hidden rounded-3xl bg-slate-950 text-white p-5 flex items-end relative shadow-lg">
                        <img src="{{ $igImg }}" alt="{{ $ig['caption'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover opacity-85 group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                        <span class="relative z-10 text-xs font-semibold">{{ $ig['caption'] ?? '' }}</span>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'custom_content')
        <div class="{{ $variant === 'full_bleed' ? 'w-full' : 'store-container' }}">
            {!! $c['html'] ?? '' !!}
        </div>

    @elseif($sec->section_type === 'call_to_action')
        <div class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl text-white p-10 sm:p-16 text-center space-y-5 shadow-2xl"
                 style="background: linear-gradient(130deg, #141038 0%, #5B21B6 50%, #EA580C 100%);">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] text-amber-300 font-bold">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-bold max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-white/85 max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <div class="flex flex-wrap justify-center gap-3.5 pt-2">
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 rounded-full bg-white text-slate-950 text-xs font-extrabold uppercase tracking-wider shadow-lg hover:scale-105 transition">{{ $c['cta_text'] }} →</a>
                    @endif
                    @if(!empty($c['secondary_cta_text']))
                        <a href="{{ $c['secondary_cta_url'] ?? route('contact') }}" class="px-7 py-3.5 rounded-full border border-white/30 bg-white/10 text-white text-xs font-extrabold uppercase tracking-wider hover:bg-white/20 transition">{{ $c['secondary_cta_text'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</section>
