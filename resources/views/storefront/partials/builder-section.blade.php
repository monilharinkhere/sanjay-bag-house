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
            $cinemaSlides = [
                [
                    'num' => '01',
                    'eyebrow' => $c['eyebrow'] ?? 'Ahmedabad Heritage Atelier · Edition 2026',
                    'title' => $c['title'] ?? 'Crafted for Journeys That Leave a Mark.',
                    'subtitle' => $c['subtitle'] ?? 'Full-grain vegetable-tanned hides, anodized cabin trunks, and whisper-quiet 360° Hinomoto hardware built for decades of movement.',
                    'image' => $demoAssetUrl($c['image_url'] ?? null, '/demo-assets/atelier-hero.jpg'),
                    'cta1_text' => $c['primary_cta_text'] ?? 'Explore Collection',
                    'cta1_url' => $c['primary_cta_url'] ?? route('shop'),
                    'cta2_text' => $c['secondary_cta_text'] ?? 'Cabin & Trunks',
                    'cta2_url' => $c['secondary_cta_url'] ?? route('category.show', 'cabin-luggage'),
                    'spotlight_label' => 'Continental Trunk Series',
                    'spotlight_meta' => 'Anodized Corner Armour · 5-Yr Warranty',
                    'spotlight_thumb' => $demoAssetUrl('/demo-assets/trunk-continental.jpg'),
                    'spotlight_url' => route('product.show', 'grand-continental-75cm-trunk'),
                ],
                [
                    'num' => '02',
                    'eyebrow' => 'Small-Batch Saddlery · Hand-Burnished Patina',
                    'title' => 'The 48-Hour Grand Tourer Holdalls.',
                    'subtitle' => 'Cut from single-origin full-grain espresso hides with solid brushed brass hardware and dedicated garment compartments.',
                    'image' => $demoAssetUrl('/demo-assets/hero-slide-2.jpg'),
                    'cta1_text' => 'Shop Weekenders',
                    'cta1_url' => route('category.show', 'weekender-duffels'),
                    'cta2_text' => 'View All Pieces',
                    'cta2_url' => route('shop'),
                    'spotlight_label' => 'Heritage 48-Hour Holdall',
                    'spotlight_meta' => 'Full-Grain Espresso Hide · ₹16,900',
                    'spotlight_thumb' => $demoAssetUrl('/demo-assets/duffel-espresso.jpg'),
                    'spotlight_url' => route('product.show', 'heritage-48-hour-weekender-holdall'),
                ],
                [
                    'num' => '03',
                    'eyebrow' => 'Boardroom to Departure Lounge',
                    'title' => 'Sculpted Executive Attachés & Totes.',
                    'subtitle' => 'Architectural silhouettes with padded 16-inch laptop vaults, concealed RFID pockets, and complimentary blind monogramming.',
                    'image' => $demoAssetUrl('/demo-assets/hero-slide-3.jpg'),
                    'cta1_text' => 'Shop Briefcases',
                    'cta1_url' => route('category.show', 'executive-briefcases'),
                    'cta2_text' => 'Everyday Totes',
                    'cta2_url' => route('category.show', 'architectural-totes'),
                    'spotlight_label' => 'The Sabarmati Attaché',
                    'spotlight_meta' => 'Vegetable-Tanned Cognac · ₹14,900',
                    'spotlight_thumb' => $demoAssetUrl('/demo-assets/briefcase-cognac.jpg'),
                    'spotlight_url' => route('product.show', 'sabarmati-attache-briefcase'),
                ],
            ];
        @endphp

        <div x-data="{
                 active: 0,
                 paused: false,
                 total: {{ count($cinemaSlides) }},
                 timer: null,
                 touchStartX: 0,
                 start() {
                     this.stop();
                     this.timer = setInterval(() => {
                         if (!this.paused) this.next();
                     }, 6500);
                 },
                 stop() {
                     if (this.timer) clearInterval(this.timer);
                 },
                 go(idx) {
                     this.active = (idx + this.total) % this.total;
                     this.start();
                 },
                 next() { this.go(this.active + 1); },
                 prev() { this.go(this.active - 1); }
             }"
             x-init="start()"
             @mouseenter="paused = true"
             @mouseleave="paused = false"
             @keydown.arrow-right.window="next()"
             @keydown.arrow-left.window="prev()"
             @touchstart.passive="touchStartX = $event.changedTouches[0].screenX"
             @touchend.passive="if ($event.changedTouches[0].screenX - touchStartX > 45) prev(); else if (touchStartX - $event.changedTouches[0].screenX > 45) next();"
             class="relative min-h-[94vh] sm:min-h-screen w-full flex flex-col justify-between bg-[#0B120D] text-white select-none overflow-hidden">

            <!-- FULL-BLEED BACKGROUND CINEMA SLIDES WITH KEN BURNS MOTION -->
            @foreach($cinemaSlides as $idx => $sl)
                <div x-cloak
                     x-show="active === {{ $idx }}"
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-700"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 z-0 overflow-hidden">
                    <img src="{{ $sl['image'] }}"
                         alt="{{ $sl['title'] }}"
                         :class="active === {{ $idx }} ? 'ken-burns-active' : ''"
                         class="w-full h-full object-cover object-center">
                    <!-- Grounded Dark Olive & Obsidian Cinema Vignette (Zero Neon) -->
                    <div class="absolute inset-0"
                         style="background:
                            linear-gradient(96deg, rgba(10, 17, 12, 0.88) 0%, rgba(14, 23, 16, 0.62) 46%, rgba(14, 23, 16, 0.22) 100%),
                            linear-gradient(180deg, rgba(10, 16, 12, 0.52) 0%, transparent 28%, transparent 68%, rgba(10, 16, 12, 0.86) 100%);"></div>
                </div>
            @endforeach

            <!-- Spacer for Floating Glass Header -->
            <div class="h-28 sm:h-32 shrink-0"></div>

            <!-- CENTER FOREGROUND: CINEMATIC TYPOGRAPHY + FLOATING FROSTED GLASS PANEL -->
            <div class="relative z-10 store-container my-auto py-8 lg:py-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">

                    <!-- Left Editorial Narrative -->
                    <div class="lg:col-span-7 space-y-6">
                        @foreach($cinemaSlides as $idx => $sl)
                            <div x-cloak
                                 x-show="active === {{ $idx }}"
                                 x-transition:enter="transition ease-out duration-700 delay-150"
                                 x-transition:enter-start="opacity-0 translate-y-6"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="space-y-5">

                                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full glass-panel-dark text-[11px] uppercase tracking-[0.22em] text-[#E6D2A6] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#D8BE8B]"></span>
                                    <span>{{ $sl['eyebrow'] }}</span>
                                </div>

                                <h1 class="font-editorial text-4xl sm:text-6xl lg:text-7xl font-semibold leading-[1.03] tracking-tight text-white drop-shadow-sm">
                                    {{ $sl['title'] }}
                                </h1>

                                <p class="text-sm sm:text-lg text-[#D7E0D8] max-w-xl leading-relaxed font-normal">
                                    {{ $sl['subtitle'] }}
                                </p>

                                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                                    <a href="{{ $sl['cta1_url'] }}"
                                       class="px-7 py-3.5 rounded-full bg-[#F5F6F2] text-[#141D16] text-xs uppercase tracking-[0.16em] font-bold hover:bg-white hover:-translate-y-0.5 transition shadow-xl">
                                        {{ $sl['cta1_text'] }} →
                                    </a>
                                    <a href="{{ $sl['cta2_url'] }}"
                                       class="px-6 py-3.5 rounded-full glass-panel-dark text-white text-xs uppercase tracking-[0.16em] font-semibold hover:bg-white/20 hover:-translate-y-0.5 transition">
                                        {{ $sl['cta2_text'] }}
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        <!-- Frosted Glass Micro-Spec Strip -->
                        <div class="pt-4 flex flex-wrap items-center gap-2.5">
                            <div class="px-3.5 py-2 rounded-2xl glass-panel-dark text-[11px] text-[#E3EAE4] flex items-center gap-2">
                                <span class="text-[#D8BE8B]">✦</span> Vegetable-Tanned Hide
                            </div>
                            <div class="px-3.5 py-2 rounded-2xl glass-panel-dark text-[11px] text-[#E3EAE4] flex items-center gap-2">
                                <span class="text-[#D8BE8B]">✦</span> 360° Silent Hinomoto Wheels
                            </div>
                            <div class="px-3.5 py-2 rounded-2xl glass-panel-dark text-[11px] text-[#E3EAE4] flex items-center gap-2">
                                <span class="text-[#D8BE8B]">✦</span> Code <strong class="text-white">ATELIER10</strong> · 10% Privilege
                            </div>
                        </div>
                    </div>

                    <!-- Right Floating Smoked-Glass Spotlight Card + Reel Switcher -->
                    <div class="lg:col-span-5 flex flex-col items-start lg:items-end gap-5">
                        @foreach($cinemaSlides as $idx => $sl)
                            <a x-cloak
                               x-show="active === {{ $idx }}"
                               x-transition:enter="transition ease-out duration-700 delay-200"
                               x-transition:enter-start="opacity-0 translate-y-5"
                               x-transition:enter-end="opacity-100 translate-y-0"
                               href="{{ $sl['spotlight_url'] }}"
                               class="w-full sm:w-88 p-3.5 rounded-3xl glass-panel-dark flex items-center gap-4 group hover:bg-white/18 transition">
                                <div class="w-16 h-20 rounded-2xl bg-white overflow-hidden shrink-0 p-1">
                                    <img src="{{ $sl['spotlight_thumb'] }}" alt="{{ $sl['spotlight_label'] }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition duration-500">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-[#D8BE8B] font-semibold">Featured in Frame</div>
                                    <div class="font-editorial text-xl font-semibold text-white truncate">{{ $sl['spotlight_label'] }}</div>
                                    <div class="text-xs text-[#CED8CF] truncate">{{ $sl['spotlight_meta'] }}</div>
                                </div>
                                <span class="w-9 h-9 rounded-full bg-white/15 group-hover:bg-white group-hover:text-[#141D16] flex items-center justify-center text-xs transition shrink-0">↗</span>
                            </a>
                        @endforeach

                        <!-- Frosted Glass Cinema Reel Controls & Progress Indicators -->
                        <div class="w-full sm:w-auto p-2.5 rounded-full glass-panel-dark flex items-center justify-between sm:justify-end gap-3">
                            <button type="button" @click="prev()" aria-label="Previous Slide" class="glass-circle-btn-dark w-9 h-9 text-xs">←</button>

                            <div class="flex items-center gap-2.5 px-1">
                                @foreach($cinemaSlides as $idx => $sl)
                                    <button type="button"
                                            @click="go({{ $idx }})"
                                            class="group flex items-center gap-2 cursor-pointer py-1">
                                        <span :class="active === {{ $idx }} ? 'text-white font-bold' : 'text-white/50 hover:text-white/80'"
                                              class="text-[11px] tracking-widest font-mono transition">{{ $sl['num'] }}</span>
                                        <span :class="active === {{ $idx }} ? 'w-12 bg-white/25' : 'w-4 bg-white/20'"
                                              class="h-1 rounded-full overflow-hidden transition-all duration-500 block">
                                            <span x-show="active === {{ $idx }} && !paused"
                                                  :key="active"
                                                  class="block h-full w-full bg-[#E6D2A6] cinema-progress-fill"></span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" @click="next()" aria-label="Next Slide" class="glass-circle-btn-dark w-9 h-9 text-xs">→</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM SMOKED-GLASS KINETIC MARQUEE RIBBON -->
            <div class="relative z-10 border-t border-white/12 bg-[#0B120D]/60 backdrop-blur-md py-3 overflow-hidden">
                <div class="marquee-track text-[11px] uppercase tracking-[0.22em] font-medium text-[#D6E0D7]">
                    @for($m = 0; $m < 2; $m++)
                        <div class="flex items-center gap-9 px-4">
                            <span class="flex items-center gap-2.5"><span class="text-[#D8BE8B]">✦</span> Full-Grain Vegetable-Tanned Leather</span>
                            <span class="flex items-center gap-2.5"><span class="text-[#D8BE8B]">✦</span> Whisper-Quiet 360° Hinomoto Spinners</span>
                            <span class="flex items-center gap-2.5"><span class="text-[#D8BE8B]">✦</span> Complimentary Blind-Debossed Monogramming</span>
                            <span class="flex items-center gap-2.5"><span class="text-[#D8BE8B]">✦</span> Insured Express Pan-India Delivery</span>
                            <span class="flex items-center gap-2.5"><span class="text-[#D8BE8B]">✦</span> 5-Year Craftsmanship &amp; Hardware Warranty</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'trust_badges')
        @php
            $items = $c['items'] ?? [];
            $icons = ['✦', '◈', '❖', '✧'];
        @endphp
        <div class="store-container -mt-8 sm:-mt-10 relative z-20">
            <div class="glass-panel-light rounded-3xl p-5 sm:p-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach($items as $idx => $item)
                    <div class="reveal-up flex items-start gap-3.5 p-2 rounded-2xl hover:bg-white/60 transition">
                        <div class="w-10 h-10 shrink-0 rounded-2xl bg-[#213224] text-[#E6D2A6] flex items-center justify-center text-sm font-bold shadow-sm">
                            {{ $icons[$idx % count($icons)] }}
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="font-semibold text-sm text-[#141D16] dark:text-white">{{ $item['title'] ?? '' }}</h3>
                            <p class="text-xs theme-muted leading-relaxed">{{ $item['desc'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'category_showcase')
        @php $cats = $ex['categories'] ?? collect(); @endphp
        <div x-data="{
                 scrollNext() { this.$refs.catTrack.scrollBy({ left: 340, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.catTrack.scrollBy({ left: -340, behavior: 'smooth' }); }
             }"
             class="store-container space-y-8">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full glass-panel-light text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? 'Atelier Departments' }}</h2>
                </div>

                <!-- Interactive Frosted Glass Slider Controls -->
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="scrollPrev()" aria-label="Scroll Left" class="glass-circle-btn w-11 h-11 text-sm">←</button>
                    <button type="button" @click="scrollNext()" aria-label="Scroll Right" class="glass-circle-btn w-11 h-11 text-sm">→</button>
                    <a href="{{ route('shop') }}" class="ml-1 px-4 py-2.5 rounded-full glass-panel-light text-xs font-semibold uppercase tracking-wider text-[#213224] hover:bg-[#213224] hover:text-white transition">
                        All Departments →
                    </a>
                </div>
            </div>

            <!-- Smooth Horizontal Snap Department Filmstrip Slider -->
            <div x-ref="catTrack" class="cinema-slider-track gap-5 pb-3 -mx-1 px-1">
                @forelse($cats as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}"
                       class="cinema-slide-item w-[265px] sm:w-[305px] vibrant-card group relative overflow-hidden p-3 flex flex-col justify-between">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-white border border-[#EAEFE7] mb-3.5">
                            @if($cat->image_path)
                                <img src="{{ $demoAssetUrl($cat->image_path) }}"
                                     alt="{{ $cat->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                            <span class="glass-circle-btn absolute top-3 right-3 w-9 h-9 text-xs">↗</span>
                            <div class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-white/85 backdrop-blur-md border border-white text-[10px] font-bold uppercase tracking-[0.16em] text-[#213224]">
                                Curated Edit
                            </div>
                        </div>

                        <div class="px-2 pb-1.5 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="font-editorial text-2xl font-semibold leading-tight">{{ $cat->name }}</h3>
                                <span class="text-xs theme-muted group-hover:text-[#213224] transition">Explore Pieces →</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="w-full text-center text-sm theme-muted py-6">Add categories in Admin → Categories to populate this slider.</div>
                @endforelse
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['featured_products', 'trending_products', 'new_arrivals']))
        @php $products = $ex['products'] ?? collect(); @endphp
        <div x-data="{
                 viewMode: 'slider',
                 scrollNext() { this.$refs.prodTrack?.scrollBy({ left: 360, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.prodTrack?.scrollBy({ left: -360, behavior: 'smooth' }); }
             }"
             class="store-container space-y-8">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full glass-panel-light text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm sm:text-base theme-muted max-w-xl">{{ $c['subtitle'] }}</p>
                    @endif
                </div>

                <!-- Frosted Glass Slider Arrows + View Mode Switcher -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex items-center p-1 rounded-full glass-panel-light text-[11px] font-semibold">
                        <button type="button"
                                @click="viewMode = 'slider'"
                                :class="viewMode === 'slider' ? 'bg-[#213224] text-white shadow-xs' : 'text-[#556157] hover:text-[#141D16]'"
                                class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                            Slider
                        </button>
                        <button type="button"
                                @click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-[#213224] text-white shadow-xs' : 'text-[#556157] hover:text-[#141D16]'"
                                class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                            Grid
                        </button>
                    </div>

                    <div x-show="viewMode === 'slider'" class="inline-flex items-center gap-2">
                        <button type="button" @click="scrollPrev()" aria-label="Previous Products" class="glass-circle-btn w-10 h-10 text-sm">←</button>
                        <button type="button" @click="scrollNext()" aria-label="Next Products" class="glass-circle-btn w-10 h-10 text-sm">→</button>
                    </div>

                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-outline !py-2.5 !px-5 !text-xs">
                            {{ $c['cta_text'] }} →
                        </a>
                    @endif
                </div>
            </div>

            @if($products->isEmpty())
                <div class="p-12 rounded-3xl glass-panel-light text-center text-sm theme-muted">
                    No published products match this curation yet.
                </div>
            @else
                <!-- Interactive Horizontal Cinema Slider Mode -->
                <div x-show="viewMode === 'slider'" x-ref="prodTrack" class="cinema-slider-track gap-5 sm:gap-6 pb-4 -mx-1 px-1">
                    @foreach($products as $prod)
                        <div class="cinema-slide-item w-[275px] sm:w-[318px]">
                            @include('storefront.partials.product-card', ['product' => $prod])
                        </div>
                    @endforeach
                </div>

                <!-- Full 4-Column Gallery Grid Mode -->
                <div x-cloak x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $prod)
                        @include('storefront.partials.product-card', ['product' => $prod])
                    @endforeach
                </div>
            @endif
        </div>

    @elseif($sec->section_type === 'bento_showcase')
        @php
            $tiles = $c['tiles'] ?? [];
            $bentoPhotos = [
                $demoAssetUrl('/demo-assets/hero-slide-2.jpg'),
                $demoAssetUrl('/demo-assets/cabin-roller-obsidian.jpg'),
                $demoAssetUrl('/demo-assets/tote-sand.jpg'),
                $demoAssetUrl('/demo-assets/atelier-hero.jpg'),
            ];
        @endphp
        <div class="store-container space-y-10">
            <div class="max-w-2xl space-y-2.5 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full glass-panel-light text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? 'Crafted by Architecture' }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                @foreach($tiles as $idx => $tile)
                    @php
                        $isWide = ($tile['span'] ?? '') === 'wide';
                        $photo = $bentoPhotos[$idx % count($bentoPhotos)];
                    @endphp

                    @if($isWide)
                        <!-- Cinematic Real-Photography + Smoked Glass Wide Bento Card -->
                        <a href="{{ $tile['url'] ?? route('shop') }}"
                           class="md:col-span-2 reveal-up group relative overflow-hidden rounded-3xl min-h-[300px] sm:min-h-[340px] p-6 sm:p-8 flex flex-col justify-between text-white shadow-xl">
                            <img src="{{ $photo }}" alt="{{ $tile['title'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#0E1610]/88 via-[#142017]/55 to-transparent"></div>

                            <div class="relative z-10 flex items-center justify-between">
                                @if(!empty($tile['tag']))
                                    <span class="px-3.5 py-1 rounded-full glass-panel-dark text-[10px] uppercase tracking-[0.2em] font-bold text-[#E6D2A6]">
                                        {{ $tile['tag'] }}
                                    </span>
                                @else
                                    <span></span>
                                @endif
                                <span class="glass-circle-btn-dark w-10 h-10 text-xs">↗</span>
                            </div>

                            <div class="relative z-10 max-w-lg p-5 rounded-2xl glass-panel-dark space-y-1.5">
                                <h3 class="font-editorial text-2xl sm:text-4xl font-semibold leading-tight">{{ $tile['title'] ?? '' }}</h3>
                                <p class="text-xs sm:text-sm text-[#D6E0D7]">{{ $tile['subtitle'] ?? '' }}</p>
                            </div>
                        </a>
                    @else
                        <!-- Crisp Frosted Crystal Studio Bento Card -->
                        <a href="{{ $tile['url'] ?? route('shop') }}"
                           class="md:col-span-1 vibrant-card reveal-up group relative overflow-hidden p-6 flex flex-col justify-between min-h-[300px]">
                            <div class="flex items-center justify-between gap-2">
                                @if(!empty($tile['tag']))
                                    <span class="px-3 py-1 rounded-full bg-[#EEF2EC] border border-[#D8E2D4] text-[10px] uppercase tracking-[0.18em] font-bold text-[#213224]">
                                        {{ $tile['tag'] }}
                                    </span>
                                @endif
                                <span class="glass-circle-btn w-9 h-9 text-xs">↗</span>
                            </div>

                            <div class="my-3 h-36 rounded-2xl bg-white border border-[#EAEFE7] overflow-hidden flex items-center justify-center p-2">
                                <img src="{{ $photo }}" alt="{{ $tile['title'] ?? '' }}" class="h-full w-auto object-contain group-hover:scale-105 transition duration-700">
                            </div>

                            <div class="space-y-1">
                                <h3 class="font-editorial text-2xl font-semibold leading-tight">{{ $tile['title'] ?? '' }}</h3>
                                <p class="text-xs sm:text-sm theme-muted line-clamp-2">{{ $tile['subtitle'] ?? '' }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'countdown_offer')
        <div x-data="{
                days: '02', hours: '14', mins: '36', secs: '48',
                init() {
                    const target = new Date('{{ $c['ends_at'] ?? now()->addDays(5)->toIso8601String() }}').getTime();
                    const tick = () => {
                        const diff = Math.max(0, target - Date.now());
                        this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                        this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                        this.mins = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                        this.secs = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                    };
                    tick();
                    setInterval(tick, 1000);
                }
             }"
             class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl min-h-[340px] p-8 sm:p-12 lg:p-16 text-white shadow-2xl flex items-center">
                <img src="{{ $demoAssetUrl('/demo-assets/hero-slide-3.jpg') }}" alt="Atelier Vault" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0"
                     style="background: linear-gradient(105deg, rgba(12, 20, 14, 0.92) 0%, rgba(22, 35, 25, 0.80) 60%, rgba(16, 26, 18, 0.65) 100%);"></div>

                <div class="relative z-10 w-full flex flex-col lg:flex-row items-center justify-between gap-10">
                    <div class="space-y-3.5 max-w-xl text-center lg:text-left">
                        @if(!empty($c['eyebrow']))
                            <span class="inline-block px-3.5 py-1 rounded-full glass-panel-dark text-[#E6D2A6] text-[10px] uppercase tracking-[0.22em] font-bold">
                                {{ $c['eyebrow'] }}
                            </span>
                        @endif
                        <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                        <p class="text-sm sm:text-base text-[#D4DED5]">{{ $c['subtitle'] ?? '' }}</p>
                    </div>

                    <!-- Frosted Smoked-Glass Digital Countdown Tiles -->
                    <div class="flex items-center gap-2.5 sm:gap-3.5">
                        @foreach(['days' => 'Days', 'hours' => 'Hours', 'mins' => 'Mins', 'secs' => 'Secs'] as $key => $lbl)
                            <div class="w-16 sm:w-20 py-3.5 rounded-2xl glass-panel-dark text-center">
                                <div class="font-editorial text-2xl sm:text-3xl font-bold text-white" x-text="{{ $key }}">00</div>
                                <div class="text-[9px] uppercase tracking-widest text-[#D8BE8B] font-bold mt-0.5">{{ $lbl }}</div>
                            </div>
                        @endforeach
                    </div>

                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}"
                           class="px-7 py-4 rounded-full bg-[#F5F6F2] text-[#141D16] font-bold text-xs uppercase tracking-[0.15em] shadow-xl hover:bg-white hover:-translate-y-0.5 transition shrink-0">
                            {{ $c['cta_text'] }} →
                        </a>
                    @endif
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'editorial_story')
        <div class="store-container reveal-up">
            <div class="glass-panel-light rounded-3xl p-6 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5 relative">
                    <div class="aspect-[4/4] rounded-2xl overflow-hidden shadow-lg">
                        <img src="{{ $demoAssetUrl('/demo-assets/atelier-hero.jpg') }}" alt="Ahmedabad Atelier" class="w-full h-full object-cover hover:scale-105 transition duration-1000">
                    </div>
                    <div class="hidden sm:flex items-center gap-3 absolute -bottom-4 -right-4 px-5 py-3.5 rounded-2xl glass-dock-dark text-white shadow-xl">
                        <span class="font-editorial text-3xl font-bold text-[#E6D2A6]">38+</span>
                        <span class="text-[11px] leading-tight text-[#DCE4DD]">Hours of Hand-Stitched<br>Finishing per Trunk</span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#EEF2EC] border border-[#D8E2D4] text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    <div class="text-sm sm:text-base theme-muted leading-relaxed space-y-4">
                        {!! $c['body'] ?? '' !!}
                    </div>
                    <div class="pt-2 flex flex-wrap items-center gap-6 border-t border-[#D8DFD4]">
                        @if(!empty($c['signature']))
                            <div class="font-editorial italic text-2xl text-[#213224]">{{ $c['signature'] }}</div>
                        @endif
                        <a href="{{ route('shop') }}" class="text-xs uppercase tracking-[0.18em] font-bold text-[#8C6D3F] hover:text-[#213224] transition">
                            Explore Heritage Pieces →
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'testimonials')
        @php $items = $c['items'] ?? []; @endphp
        <div x-data="{
                 scrollNext() { this.$refs.revTrack?.scrollBy({ left: 380, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.revTrack?.scrollBy({ left: -380, behavior: 'smooth' }); }
             }"
             class="store-container space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div class="space-y-2">
                    @if(!empty($c['eyebrow']))
                        <span class="inline-block px-3.5 py-1 rounded-full glass-panel-light text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                            {{ $c['eyebrow'] }}
                        </span>
                    @endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? 'Collectors & Patrons' }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="scrollPrev()" aria-label="Previous Review" class="glass-circle-btn w-10 h-10 text-sm">←</button>
                    <button type="button" @click="scrollNext()" aria-label="Next Review" class="glass-circle-btn w-10 h-10 text-sm">→</button>
                </div>
            </div>

            <div x-ref="revTrack" class="cinema-slider-track gap-6 pb-3 -mx-1 px-1">
                @foreach($items as $t)
                    <blockquote class="cinema-slide-item w-[310px] sm:w-[400px] glass-panel-light rounded-3xl p-7 sm:p-8 flex flex-col justify-between space-y-5">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full bg-[#EEF2EC] text-[#8C6D3F] text-xs tracking-widest font-bold">
                                    {{ str_repeat('★', (int) ($t['rating'] ?? 5)) }}
                                </span>
                                <span class="text-[10px] uppercase tracking-widest text-[#213224] font-semibold">Verified Collector</span>
                            </div>
                            <p class="font-editorial text-xl sm:text-2xl leading-relaxed">“{{ $t['quote'] ?? '' }}”</p>
                        </div>
                        <footer class="pt-4 border-t border-[#DCE3D8] flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-[#213224] text-[#E6D2A6] flex items-center justify-center font-bold text-xs">
                                {{ mb_substr($t['author'] ?? 'S', 0, 1) }}
                            </div>
                            <div class="text-xs">
                                <div class="font-bold">{{ $t['author'] ?? '' }}</div>
                                <div class="theme-muted">{{ $t['role'] ?? '' }}</div>
                            </div>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'faq_accordion')
        @php $items = $c['items'] ?? []; @endphp
        <div class="store-container max-w-4xl space-y-8">
            <div class="text-center space-y-2 reveal-up">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full glass-panel-light text-[10px] uppercase tracking-[0.22em] font-bold text-[#213224]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold">{{ $c['title'] ?? '' }}</h2>
            </div>
            <div class="space-y-3 reveal-up">
                @foreach($items as $idx => $faq)
                    <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="glass-panel-light rounded-2xl px-6 py-4.5">
                        <button type="button" @click="open = !open" class="w-full flex items-center justify-between text-left font-semibold text-sm sm:text-base gap-4 cursor-pointer">
                            <span>{{ $faq['q'] ?? '' }}</span>
                            <span class="w-7 h-7 rounded-full bg-[#EEF2EC] text-[#213224] flex items-center justify-center text-sm font-bold shrink-0 transition-transform duration-300" :class="open ? 'rotate-45 bg-[#213224] text-white' : ''">+</span>
                        </button>
                        <div x-cloak x-show="open" x-transition class="pt-3 text-sm theme-muted leading-relaxed">
                            {{ $faq['a'] ?? '' }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif($sec->section_type === 'newsletter_signup')
        <div class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl p-8 sm:p-14 text-center space-y-6 shadow-2xl text-white"
                 style="background: radial-gradient(circle at 18% 20%, rgba(84, 115, 89, 0.30) 0%, transparent 48%), linear-gradient(140deg, #131E16 0%, #1F3023 55%, #162319 100%);">
                @if(!empty($c['eyebrow']))
                    <span class="inline-block px-3.5 py-1 rounded-full glass-panel-dark text-[10px] uppercase tracking-[0.22em] font-bold text-[#E6D2A6]">
                        {{ $c['eyebrow'] }}
                    </span>
                @endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-[#CFD9D0] max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="max-w-lg mx-auto flex flex-col sm:flex-row gap-2.5 p-2 rounded-3xl sm:rounded-full glass-panel-dark">
                    @csrf
                    <input type="hidden" name="source" value="homepage_builder">
                    <input type="email" name="email" required placeholder="Enter your email address"
                           class="flex-1 bg-transparent px-5 py-3 text-sm text-white placeholder-[#B4C2B6] focus:outline-none">
                    <button type="submit" class="px-7 py-3 rounded-full bg-[#F5F6F2] text-[#141D16] font-bold text-xs uppercase tracking-[0.14em] hover:bg-white transition cursor-pointer">
                        {{ $c['button_text'] ?? 'Request Invite' }} →
                    </button>
                </form>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_slider')
        @php $slides = $c['slides'] ?? []; @endphp
        <div x-data="{ active: 0 }" class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl min-h-[500px] text-white flex items-center shadow-2xl bg-[#131E16]">
                @foreach($slides as $i => $sl)
                    <div x-show="active === {{ $i }}" x-transition.opacity.duration.500ms class="w-full px-8 sm:px-16 py-20 relative">
                        @if(!empty($sl['image_url']))
                            <img src="{{ $demoAssetUrl($sl['image_url']) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50">
                        @endif
                        <div class="relative max-w-2xl space-y-5 p-8 rounded-3xl glass-panel-dark">
                            @if(!empty($sl['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] text-[#E6D2A6] font-semibold">{{ $sl['eyebrow'] }}</div>@endif
                            <h2 class="font-editorial text-4xl sm:text-6xl font-semibold leading-tight">{{ $sl['title'] ?? '' }}</h2>
                            <p class="text-base text-[#DCE4DD]">{{ $sl['subtitle'] ?? '' }}</p>
                            @if(!empty($sl['cta_text']))
                                <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 rounded-full bg-white text-[#141D16] text-xs font-bold uppercase tracking-wider">{{ $sl['cta_text'] }} →</a>
                            @endif
                        </div>
                    </div>
                @endforeach
                @if(count($slides) > 1)
                    <div class="absolute bottom-6 right-8 flex gap-2">
                        @foreach($slides as $i => $sl)
                            <button type="button" @click="active = {{ $i }}" :class="active === {{ $i }} ? 'bg-white w-9' : 'bg-white/40 w-2.5'" class="h-2 rounded-full transition-all cursor-pointer"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'split_banner')
        <div class="store-container reveal-up">
            <div class="glass-panel-light rounded-3xl p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="{{ $variant === 'image_left' ? 'lg:order-2' : '' }} space-y-5">
                    @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] font-semibold text-[#8C6D3F]">{{ $c['eyebrow'] }}</div>@endif
                    <h2 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-base theme-muted leading-relaxed">{{ $c['subtitle'] ?? $c['body'] ?? '' }}</p>
                    @if(!empty($c['cta_text']))
                        <div class="pt-2">
                            <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }} →</a>
                        </div>
                    @endif
                </div>
                <div class="{{ $variant === 'image_left' ? 'lg:order-1' : '' }} aspect-[5/4] overflow-hidden rounded-2xl bg-white border border-[#E4EAE1] p-4">
                    <img src="{{ $demoAssetUrl($c['image_url'] ?? null, '/demo-assets/duffel-espresso.jpg') }}" alt="{{ $c['title'] ?? '' }}" class="w-full h-full object-contain hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'hero_video')
        <div class="relative py-32 px-4 sm:px-6 lg:px-8 text-white text-center overflow-hidden bg-[#111B13]">
            @if(!empty($c['video_url']))
                <video src="{{ $c['video_url'] }}" autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-45"></video>
            @endif
            <div class="relative max-w-3xl mx-auto p-8 sm:p-12 rounded-3xl glass-panel-dark space-y-5">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.25em] text-[#E6D2A6] font-semibold">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-4xl sm:text-6xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                <p class="text-base text-[#D6E0D7]">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 rounded-full bg-white text-[#141D16] text-xs font-bold uppercase tracking-wider">{{ $c['cta_text'] }} →</a>
                @endif
            </div>
        </div>

    @elseif($sec->section_type === 'collection_grid')
        @php $cols = $ex['collections'] ?? collect(); @endphp
        <div class="store-container space-y-8">
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold reveal-up">{{ $c['title'] ?? 'Curated Capsules' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($cols as $idx => $col)
                    <a href="{{ route('collection.show', $col->slug) }}"
                       class="glass-panel-light rounded-3xl reveal-up p-8 flex flex-col justify-between min-h-56 hover:-translate-y-1.5 transition duration-300">
                        <span class="inline-block self-start px-3 py-1 rounded-full bg-[#EEF2EC] text-[#213224] text-[10px] font-bold uppercase tracking-widest">Curated Capsule</span>
                        <div class="space-y-1.5">
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold">{{ $col->name }}</h3>
                            <p class="text-xs sm:text-sm theme-muted line-clamp-2">{{ $col->description }}</p>
                        </div>
                    </a>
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
                    <div class="text-xs uppercase tracking-[0.2em] font-semibold text-[#8C6D3F]">{{ $c['eyebrow'] ?? 'Lookbook' }}</div>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold">{{ $c['title'] ?? '' }}</h2>
                </div>
                <span class="px-4 py-1.5 rounded-full glass-panel-light text-xs font-semibold text-[#213224]">{{ $c['handle'] ?? '@sanjaybaghouse' }}</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach(($c['items'] ?? []) as $idx => $ig)
                    @php $igImg = $demoAssetUrl($ig['image_url'] ?? null, $fallbackPhotos[$idx % count($fallbackPhotos)]); @endphp
                    <a href="{{ $ig['link'] ?? route('shop') }}" class="vibrant-card reveal-up group overflow-hidden p-3 flex flex-col justify-between">
                        <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-white mb-2.5">
                            <img src="{{ $igImg }}" alt="{{ $ig['caption'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <span class="px-1.5 pb-1 text-xs font-medium">{{ $ig['caption'] ?? '' }}</span>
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
                 style="background: linear-gradient(135deg, #131E16 0%, #243728 100%);">
                @if(!empty($c['eyebrow']))<div class="text-xs uppercase tracking-[0.22em] text-[#E6D2A6] font-semibold">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-[#CFD8CF] max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <div class="pt-2">
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="inline-block px-8 py-4 rounded-full bg-white text-[#141D16] font-bold text-xs uppercase tracking-wider hover:bg-[#F5F6F2] transition">
                            {{ $c['cta_text'] }} →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif
</section>
