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

    $demoAssetUrl = static function (?string $path, string $fallback = ''): string {
        $u = !empty($path) ? $path : $fallback;
        if (str_starts_with($u, '/demo-assets/') && !str_contains($u, '?')) {
            $full = public_path(ltrim($u, '/'));
            if (is_file($full)) {
                $u .= '?v=' . filemtime($full);
            }
        }
        return $u;
    };
@endphp

<section id="section-{{ $sec->id }}"
         data-section-type="{{ $sec->section_type }}"
         class="relative overflow-hidden {{ implode(' ', $visClasses) }} {{ in_array($sec->section_type, ['hero_fullscreen', 'hero_video']) ? '' : $padClass }}"
         style="{{ $inlineStyle }}">

    @if($sec->section_type === 'hero_fullscreen')
        @php
            $heroImg = $demoAssetUrl($c['image_url'] ?? null, '/demo-assets/atelier-hero.jpg');
        @endphp
        <div class="relative min-h-[80vh] flex flex-col justify-between overflow-hidden"
             style="background: radial-gradient(circle at 80% 25%, rgba(122, 148, 124, 0.16) 0%, transparent 48%), linear-gradient(135deg, #162118 0%, #213224 55%, #2A3D2E 100%); color: #F5F6F2;">

            <!-- Subtle Botanical Olive Ambient Glow -->
            <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#4D6851]/20 blur-3xl orb-float"></div>
            <div class="pointer-events-none absolute bottom-12 right-12 w-96 h-96 rounded-full bg-[#C4A670]/10 blur-3xl orb-float-delayed"></div>

            <div class="relative z-10 store-container py-16 lg:py-24 flex-1 flex items-center">
                @if($variant === 'centered')
                    <div class="max-w-3xl mx-auto text-center space-y-7 reveal-up">
                        @if(!empty($c['eyebrow']))
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] uppercase tracking-[0.22em] font-semibold bg-[#F4F6F1] text-[#1E2D21] shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#3B5240]"></span>
                                {{ $c['eyebrow'] }}
                            </span>
                        @endif
                        <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-semibold tracking-tight leading-[1.05]">
                            {{ $c['title'] ?? '' }}
                        </h1>
                        @if(!empty($c['subtitle']))
                            <p class="text-base sm:text-lg text-[#D5DDD5] leading-relaxed max-w-2xl mx-auto">{{ $c['subtitle'] }}</p>
                        @endif
                        <div class="flex flex-wrap justify-center gap-4 pt-2">
                            @if(!empty($c['cta_text']))
                                <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1D2B20] hover:bg-white text-xs uppercase tracking-[0.14em] font-bold shadow-md transition">
                                    {{ $c['cta_text'] }} →
                                </a>
                            @endif
                            @if(!empty($c['secondary_cta_text']))
                                <a href="{{ $c['secondary_cta_url'] ?? '/page/about-us' }}" class="px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.14em] font-semibold text-[#F2F4F0] border border-white/25 bg-white/8 hover:bg-white/15 transition">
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
                                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-[11px] uppercase tracking-[0.2em] font-semibold bg-[#EEF2EC] text-[#1E2D21] shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#3B5240]"></span>
                                    {{ $c['eyebrow'] }}
                                </span>
                            @endif

                            <h1 class="font-editorial text-4xl sm:text-6xl lg:text-[4.1rem] font-semibold tracking-tight leading-[1.06] text-[#F7F7F3]">
                                {{ $c['title'] ?? 'Engineered for Remarkable Journeys' }}
                            </h1>

                            @if(!empty($c['subtitle']))
                                <p class="text-base sm:text-lg text-[#CFD8CF] leading-relaxed max-w-xl">
                                    {{ $c['subtitle'] }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-3.5 pt-2">
                                @if(!empty($c['cta_text']))
                                    <a href="{{ $c['cta_url'] ?? route('shop') }}"
                                       class="px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1B291E] hover:bg-white hover:-translate-y-0.5 text-xs uppercase tracking-[0.14em] font-bold shadow-lg transition-all">
                                        {{ $c['cta_text'] }} →
                                    </a>
                                @endif
                                @if(!empty($c['secondary_cta_text']))
                                    <a href="{{ $c['secondary_cta_url'] ?? '/page/about-us' }}"
                                       class="px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.14em] font-semibold text-[#F2F4F0] border border-white/25 bg-white/6 hover:bg-white/14 transition">
                                        {{ $c['secondary_cta_text'] }}
                                    </a>
                                @endif
                            </div>

                            <!-- Defined Light Metric Pills -->
                            <div class="grid grid-cols-3 gap-3 pt-4 max-w-lg">
                                <div class="px-3.5 py-3 rounded-xl bg-white/8 border border-white/12">
                                    <div class="text-lg sm:text-xl font-bold text-[#F7F7F3]">100%</div>
                                    <div class="text-[11px] text-[#C5D0C6]">Full-Grain Hide</div>
                                </div>
                                <div class="px-3.5 py-3 rounded-xl bg-white/8 border border-white/12">
                                    <div class="text-lg sm:text-xl font-bold text-[#E2CCA0]">4.9 ★</div>
                                    <div class="text-[11px] text-[#C5D0C6]">Collector Rating</div>
                                </div>
                                <div class="px-3.5 py-3 rounded-xl bg-white/8 border border-white/12">
                                    <div class="text-lg sm:text-xl font-bold text-[#F7F7F3]">5-Yr</div>
                                    <div class="text-[11px] text-[#C5D0C6]">Atelier Warranty</div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Framed Studio Campaign Visual + Clean Light Floating Cards -->
                        <div class="lg:col-span-6 relative reveal-up">
                            <div class="relative p-2.5 rounded-2xl bg-white/10 border border-white/15 shadow-2xl group">
                                <div class="overflow-hidden rounded-xl aspect-[16/11] bg-[#141D15]">
                                    <img src="{{ $heroImg }}"
                                         alt="{{ $c['title'] ?? 'Sanjay Bag House' }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                </div>

                                <!-- Defined Light Component Card Top-Right -->
                                <div class="hidden sm:flex items-center gap-2.5 absolute -top-4 right-5 px-4 py-2.5 rounded-xl bg-[#F7F7F3] text-[#182119] border border-[#DCE2D9] shadow-lg">
                                    <span class="w-7 h-7 rounded-lg bg-[#213224] flex items-center justify-center text-[#E2CCA0] font-bold text-xs">✦</span>
                                    <div class="text-left">
                                        <div class="text-[10px] uppercase tracking-wider text-[#5A665C] font-bold">Handcrafted Atelier</div>
                                        <div class="text-xs font-semibold text-[#182119]">Tuscan Hide & Hinomoto 360°</div>
                                    </div>
                                </div>

                                <!-- Defined Light Component Pill Bottom-Left -->
                                <a href="{{ route('shop') }}" class="hidden sm:flex items-center gap-3 absolute -bottom-4 left-5 px-4 py-2.5 rounded-xl bg-[#FFFFFF] text-[#182119] border border-[#DCE2D9] shadow-lg hover:-translate-y-0.5 transition">
                                    <span class="px-2.5 py-1 rounded-full bg-[#213224] text-[#F7F7F3] text-[10px] font-bold uppercase tracking-wider">ATELIER10</span>
                                    <span class="text-xs font-semibold">10% Privilege on First Order →</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Subtle Dark Olive Kinetic Marquee Strip -->
            <div class="relative z-10 border-t border-white/10 bg-[#141E16]/85 py-3 overflow-hidden">
                <div class="marquee-track text-[11px] uppercase tracking-[0.2em] font-medium text-[#D6DED6]">
                    @for($m = 0; $m < 2; $m++)
                        <div class="flex items-center gap-8 px-4">
                            <span class="flex items-center gap-2"><span class="text-[#C8AD78]">✦</span> Full-Grain Vegetable-Tanned Leather</span>
                            <span class="flex items-center gap-2"><span class="text-[#C8AD78]">✦</span> Whisper-Quiet 360° Hinomoto Spinners</span>
                            <span class="flex items-center gap-2"><span class="text-[#C8AD78]">✦</span> Complimentary Blind-Debossed Monogramming</span>
                            <span class="flex items-center gap-2"><span class="text-[#C8AD78]">✦</span> Insured Express Pan-India Delivery</span>
                            <span class="flex items-center gap-2"><span class="text-[#C8AD78]">✦</span> 5-Year Craftsmanship & Hardware Warranty</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_slider')
        @php $slides = $c['slides'] ?? []; @endphp
        <div x-data="{ active: 0 }" class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-2xl text-[#F7F7F3] p-8 sm:p-16 min-h-[440px] flex items-center shadow-xl"
                 style="background: linear-gradient(135deg, #18241A 0%, #26392A 100%);">
                @foreach($slides as $idx => $sl)
                    <div x-show="active === {{ $idx }}" class="relative z-10 max-w-2xl space-y-5">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] text-[#213224] text-xs uppercase tracking-[0.2em] font-bold">{{ $sl['eyebrow'] ?? '' }}</span>
                        <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $sl['title'] ?? '' }}</h2>
                        <p class="text-[#CFD8CF] text-base">{{ $sl['subtitle'] ?? '' }}</p>
                        @if(!empty($sl['cta_text']))
                            <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1D2B20] text-xs font-bold uppercase tracking-wider">{{ $sl['cta_text'] }}</a>
                        @endif
                    </div>
                @endforeach
                @if(count($slides) > 1)
                    <div class="absolute bottom-6 right-8 z-10 flex gap-2">
                        @foreach($slides as $idx => $sl)
                            <button @click="active = {{ $idx }}" :class="active === {{ $idx }} ? 'w-8 bg-[#D4BA86]' : 'w-2.5 bg-white/35'" class="h-2.5 rounded-full transition-all cursor-pointer"></button>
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
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] text-xs uppercase tracking-[0.2em] font-semibold text-[#213224]">{{ $c['eyebrow'] }}</span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-base theme-muted leading-relaxed">{{ $c['subtitle'] ?? $c['body'] ?? '' }}</p>
                    @if(!empty($c['cta_text']))
                        <div class="pt-2">
                            <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }} →</a>
                        </div>
                    @endif
                </div>
                <div class="{{ $variant === 'image_left' ? 'lg:order-1' : '' }} p-2.5 rounded-2xl bg-white border theme-border shadow-md">
                    <div class="aspect-[5/4] overflow-hidden rounded-xl bg-white">
                        <img src="{{ $demoAssetUrl($c['image_url'] ?? null, '/demo-assets/duffel-espresso.jpg') }}" alt="{{ $c['title'] ?? '' }}" class="w-full h-full object-contain hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_video')
        <div class="relative py-28 px-4 sm:px-6 lg:px-8 text-[#F7F7F3] text-center overflow-hidden"
             style="background: linear-gradient(135deg, #172219 0%, #263829 100%);">
            @if(!empty($c['video_url']))
                <video src="{{ $c['video_url'] }}" autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-40"></video>
            @endif
            <div class="relative z-10 max-w-3xl mx-auto space-y-5 reveal-up">
                <div class="text-xs uppercase tracking-[0.22em] text-[#D4BA86] font-semibold">{{ $c['eyebrow'] ?? '' }}</div>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                <p class="text-base text-[#CFD8CF]">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1D2B20] text-xs font-bold uppercase tracking-wider">{{ $c['cta_text'] }}</a>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'promo_banner')
        <div class="store-container reveal-up">
            <div class="p-8 sm:p-10 rounded-2xl bg-[#EEF2EC] border border-[#D4DDD1] text-[#182119] flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="space-y-1.5 text-center lg:text-left">
                    @if(!empty($c['badge']))
                        <span class="inline-block px-3 py-1 text-[10px] font-bold uppercase tracking-widest bg-[#213224] text-[#F7F7F3] rounded-full">{{ $c['badge'] }}</span>
                    @endif
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold">{{ $c['title'] ?? '' }}</h3>
                    <p class="text-sm theme-muted">{{ $c['subtitle'] ?? '' }}</p>
                </div>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary shrink-0">{{ $c['cta_text'] }} →</a>
                @endif
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['featured_products', 'trending_products', 'new_arrivals', 'best_sellers', 'product_carousel', 'product_grid']))
        @php $products = $ex['products'] ?? collect(); @endphp
        <div class="store-container space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EEF2EC] border border-[#D8E0D5] text-[11px] uppercase tracking-[0.18em] font-semibold text-[#213224]">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold tracking-tight">{{ $c['title'] ?? '' }}</h2>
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
        @php $cats = $ex['categories'] ?? collect(); @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] border border-[#D8E0D5] text-[11px] uppercase tracking-[0.2em] font-semibold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @forelse($cats as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="vibrant-card reveal-up group relative overflow-hidden p-3 flex flex-col justify-between">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-white mb-3">
                            @if($cat->image_path)
                                <img src="{{ $demoAssetUrl($cat->image_path) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                            <span class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-[#EEF2EC] text-[#213224] group-hover:bg-[#213224] group-hover:text-white flex items-center justify-center text-xs font-bold shadow-xs transition">
                                ↗
                            </span>
                        </div>

                        <div class="px-1.5 pb-1.5 space-y-1">
                            <span class="inline-block text-[10px] font-semibold uppercase tracking-[0.16em] text-[#5A665C]">
                                Department
                            </span>
                            <h3 class="font-editorial text-xl sm:text-2xl font-semibold leading-tight text-[#182119]">{{ $cat->name }}</h3>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#213224] group-hover:translate-x-0.5 transition">
                                Explore Collection →
                            </span>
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
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold reveal-up">{{ $c['title'] ?? 'Curated Capsules' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($cols as $idx => $col)
                    <a href="{{ route('collection.show', $col->slug) }}"
                       class="vibrant-card reveal-up p-8 flex flex-col justify-between min-h-56 {{ $idx === 0 ? '!bg-[#213224] !text-[#F7F7F3] !border-[#213224]' : '' }}">
                        <span class="inline-block self-start px-3 py-1 rounded-full {{ $idx === 0 ? 'bg-white/15 text-[#F2F4F0]' : 'bg-[#EEF2EC] text-[#213224]' }} text-[10px] font-bold uppercase tracking-widest">Curated Capsule</span>
                        <div class="space-y-1.5">
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold">{{ $col->name }}</h3>
                            <p class="text-xs sm:text-sm {{ $idx === 0 ? 'text-[#CFD8CF]' : 'theme-muted' }} line-clamp-2">{{ $col->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'bento_showcase')
        @php
            $tiles = $c['tiles'] ?? [];
            $bentoStyles = [
                ['bg' => '#213224', 'dark' => true, 'border' => 'border-[#2B402F]', 'pill' => 'bg-[#F4F6F1] text-[#1D2B20]'],
                ['bg' => '#FFFFFF', 'dark' => false, 'border' => 'border-[#DCE2D9]', 'pill' => 'bg-[#EEF2EC] text-[#213224]'],
                ['bg' => '#EEF2EC', 'dark' => false, 'border' => 'border-[#D4DDD1]', 'pill' => 'bg-[#213224] text-[#F7F7F3]'],
                ['bg' => '#F4F1EA', 'dark' => false, 'border' => 'border-[#E4DFD3]', 'pill' => 'bg-[#213224] text-[#F7F7F3]'],
            ];
        @endphp
        <div class="store-container space-y-10">
            <div class="max-w-2xl space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] border border-[#D8E0D5] text-[11px] uppercase tracking-[0.2em] font-semibold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                @foreach($tiles as $idx => $tile)
                    @php $bs = $bentoStyles[$idx % count($bentoStyles)]; @endphp
                    <a href="{{ $tile['url'] ?? route('shop') }}"
                       style="background-color: {{ $bs['bg'] }};"
                       class="{{ ($tile['span'] ?? '') === 'wide' ? 'md:col-span-2' : 'md:col-span-1' }} reveal-up spotlight-card group relative overflow-hidden p-8 sm:p-9 min-h-64 rounded-2xl border {{ $bs['border'] }} {{ $bs['dark'] ? 'text-[#F7F7F3]' : 'text-[#182119]' }} flex flex-col justify-between shadow-sm hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                        <div class="relative z-10 flex items-center justify-between">
                            @if(!empty($tile['tag']))
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.16em] {{ $bs['pill'] }}">
                                    {{ $tile['tag'] }}
                                </span>
                            @else
                                <span></span>
                            @endif
                            <span class="w-8 h-8 rounded-full {{ $bs['dark'] ? 'bg-white/12 text-white' : 'bg-[#213224]/8 text-[#213224]' }} flex items-center justify-center text-xs font-bold group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">↗</span>
                        </div>

                        <div class="relative z-10 space-y-2 max-w-lg pt-6">
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold leading-tight">{{ $tile['title'] ?? '' }}</h3>
                            <p class="text-xs sm:text-sm {{ $bs['dark'] ? 'text-[#CFD8CF]' : 'text-[#5A665C]' }} leading-relaxed">{{ $tile['desc'] ?? '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'brand_showcase')
        @php $brands = $ex['brands'] ?? collect(); @endphp
        <div class="store-container text-center space-y-6 reveal-up">
            <div class="text-xs uppercase tracking-[0.22em] font-semibold theme-muted">{{ $c['title'] ?? 'House Labels' }}</div>
            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14">
                @foreach($brands as $b)
                    <span class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--color-primary)]">{{ $b->name }}</span>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'editorial_story')
        <div class="store-container reveal-up">
            <div class="max-w-5xl mx-auto px-6 sm:px-14 py-14 sm:py-16 rounded-2xl bg-[#FFFFFF] border theme-border text-center space-y-6 shadow-sm">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] text-xs uppercase tracking-[0.22em] font-semibold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight max-w-3xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <div class="w-16 h-[2px] mx-auto bg-[#3B5240]"></div>
                <p class="text-base sm:text-lg theme-muted leading-relaxed max-w-3xl mx-auto">{{ $c['body'] ?? '' }}</p>
                @if(!empty($c['signature']))
                    <div class="pt-2 font-editorial text-lg italic text-[var(--color-primary)]">— {{ $c['signature'] }}</div>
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
                 style="background: linear-gradient(130deg, #19261C 0%, #273A2B 100%);"
                 class="relative overflow-hidden rounded-2xl text-[#F7F7F3] p-8 sm:p-14 flex flex-col lg:flex-row items-center justify-between gap-8 shadow-xl">

                <div class="relative z-10 space-y-3 max-w-xl text-center lg:text-left">
                    <span class="inline-block px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#EEF2EC] text-[#1D2B20]">
                        {{ $c['discount_badge'] ?? 'LIMITED PRIVILEGE' }}
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-sm sm:text-base text-[#CFD8CF]">{{ $c['subtitle'] ?? '' }}</p>
                </div>

                <!-- Defined Light Timer Cards -->
                <div class="relative z-10 flex items-center gap-3 sm:gap-4">
                    @foreach(['days' => 'Days', 'hours' => 'Hours', 'mins' => 'Mins', 'secs' => 'Secs'] as $tk => $tl)
                        <div class="w-16 sm:w-20 py-3.5 rounded-xl bg-[#F7F7F3] text-[#182119] text-center shadow-md">
                            <div class="text-xl sm:text-2xl font-bold font-mono text-[#213224]" x-text="{{ $tk }}">00</div>
                            <div class="text-[10px] uppercase tracking-widest text-[#5A665C] font-semibold">{{ $tl }}</div>
                        </div>
                    @endforeach
                </div>

                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}"
                       class="relative z-10 px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1D2B20] text-xs font-bold uppercase tracking-wider shadow-md hover:bg-white transition shrink-0">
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
        @endphp
        <div class="store-container space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] text-[11px] uppercase tracking-[0.2em] font-semibold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($items as $it)
                    <div class="vibrant-card spotlight-card reveal-up p-7 sm:p-8 flex flex-col justify-between gap-6">
                        <div class="space-y-4 relative z-10">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full bg-[#EEF2EC] text-[#213224] text-xs font-semibold tracking-wider">
                                    {{ str_repeat('★', (int) ($it['rating'] ?? 5)) }}
                                </span>
                                <span class="font-editorial text-4xl leading-none text-[#8C6D3F] opacity-40">“</span>
                            </div>
                            <p class="text-sm sm:text-[15px] leading-relaxed opacity-90">“{{ $it['quote'] ?? '' }}”</p>
                        </div>
                        <div class="relative z-10 flex items-center gap-3 pt-4 border-t theme-border">
                            <div class="w-10 h-10 rounded-full bg-[#213224] text-[#F7F7F3] font-semibold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($it['author'] ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-xs sm:text-sm">{{ $it['author'] ?? '' }}</div>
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
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.2em] font-semibold text-[#3B5240]">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? 'Frequently Asked Questions' }}</h2>
            </div>
            <div class="space-y-3">
                @foreach($faqs as $idx => $faq)
                    <div class="vibrant-card px-6 py-4">
                        <button type="button" @click="openIdx = openIdx === {{ $idx }} ? -1 : {{ $idx }}" class="w-full flex items-center justify-between text-left font-semibold text-sm sm:text-base py-1 cursor-pointer">
                            <span>{{ $faq->question }}</span>
                            <span class="w-7 h-7 rounded-full bg-[#EEF2EC] flex items-center justify-center text-sm font-bold text-[#213224]" x-text="openIdx === {{ $idx }} ? '−' : '+'"></span>
                        </button>
                        <div x-cloak x-show="openIdx === {{ $idx }}" class="pt-3 text-sm theme-muted leading-relaxed">{{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'newsletter_signup')
        <div class="store-container reveal-up">
            <div class="relative overflow-hidden p-8 sm:p-14 rounded-2xl bg-[#EEF2EC] border border-[#D4DDD1] text-center max-w-4xl mx-auto space-y-5">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] font-semibold text-[#3B5240]">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-[#182119]">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-[#5A665C] max-w-lg mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto pt-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Enter your email address"
                           class="flex-1 px-5 py-3.5 rounded-full text-sm bg-white border border-[#CED8CB] text-[#182119] placeholder-[#7B877D] focus:outline-none focus:border-[#213224]">
                    <button type="submit" class="btn-luxury-primary shrink-0">{{ $c['button_text'] ?? 'Subscribe' }} →</button>
                </form>
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['trust_badges', 'service_highlights']))
        @php $icons = ['✦', '◈', '♛', '✓']; @endphp
        <div class="store-container space-y-8">
            @if(!empty($c['title']))
                <h2 class="font-editorial text-center text-3xl sm:text-4xl font-semibold reveal-up">{{ $c['title'] }}</h2>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(($c['items'] ?? []) as $idx => $item)
                    <div class="vibrant-card spotlight-card reveal-up p-6 sm:p-7 space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-[#EEF2EC] border border-[#D4DDD1] text-[#213224] font-bold text-sm flex items-center justify-center">
                            {{ $icons[$idx % count($icons)] }}
                        </div>
                        <h3 class="font-semibold text-base">{{ $item['title'] ?? '' }}</h3>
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
                    <div class="text-xs uppercase tracking-[0.2em] font-semibold text-[#3B5240]">{{ $c['eyebrow'] ?? 'Lookbook' }}</div>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-[#EEF2EC] text-xs font-semibold text-[#213224]">{{ $c['handle'] ?? '@sanjaybaghouse' }}</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach(($c['items'] ?? []) as $idx => $ig)
                    @php $igImg = $demoAssetUrl($ig['image_url'] ?? null, $fallbackPhotos[$idx % count($fallbackPhotos)]); @endphp
                    <a href="{{ $ig['link'] ?? route('shop') }}" class="vibrant-card reveal-up group overflow-hidden p-3 flex flex-col justify-between">
                        <div class="aspect-[4/5] overflow-hidden rounded-xl bg-white mb-2.5">
                            <img src="{{ $igImg }}" alt="{{ $ig['caption'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <span class="px-1.5 pb-1 text-xs font-medium text-[#182119]">{{ $ig['caption'] ?? '' }}</span>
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
            <div class="relative overflow-hidden rounded-2xl text-[#F7F7F3] p-10 sm:p-16 text-center space-y-5 shadow-xl"
                 style="background: linear-gradient(135deg, #19261C 0%, #273A2B 100%);">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] text-[#D4BA86] font-semibold">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-[#CFD8CF] max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <div class="flex flex-wrap justify-center gap-3.5 pt-2">
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="px-7 py-3.5 rounded-full bg-[#F7F7F3] text-[#1D2B20] text-xs font-bold uppercase tracking-wider hover:bg-white transition">{{ $c['cta_text'] }} →</a>
                    @endif
                    @if(!empty($c['secondary_cta_text']))
                        <a href="{{ $c['secondary_cta_url'] ?? route('contact') }}" class="px-7 py-3.5 rounded-full border border-white/25 bg-white/8 text-white text-xs font-semibold uppercase tracking-wider hover:bg-white/15 transition">{{ $c['secondary_cta_text'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</section>
