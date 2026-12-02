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
         class="relative overflow-hidden {{ implode(' ', $visClasses) }} {{ in_array($sec->section_type, ['hero_fullscreen', 'hero_video', 'trust_badges']) ? '' : $padClass }}"
         style="{{ $inlineStyle }}">

    {{-- =======================================================================
         1. KINETIC TYPOGRAPHY AGENCY HERO STAGE (Korsa / Piccollo / Freitag)
            Counter-Scrolling Giant Kinetic Text BEHIND Floating 3D Cutout Bags!
         ======================================================================= --}}
    @if($sec->section_type === 'hero_fullscreen')
        @php
            $cutoutVer = @filemtime(public_path('demo-assets/cutouts/backpack-olive.png')) ?: time();
            $heroCandidateSlugs = [
                'meridian-commuter-leather-backpack',
                'sabarmati-attache-briefcase',
                'voyager-55cm-cabin-spinner-pro',
                'heritage-48-hour-weekender-holdall',
            ];
            $existingHeroSlugs = \Illuminate\Support\Facades\Schema::hasTable('products')
                ? \App\Models\Product::publishedForStorefront()->whereIn('products.slug', $heroCandidateSlugs)->pluck('products.slug')->flip()->all()
                : [];
            $heroSlugUrl = static fn (string $s): string => isset($existingHeroSlugs[$s]) ? route('product.show', $s) : route('shop');

            $heroPieces = [
                [
                    'index' => '01',
                    'code' => 'SBH-BP05',
                    'label' => 'ALPINE RUCKSACK',
                    'marqueeTop' => 'ALPINE RUCKSACK • WAXED HERITAGE CANVAS •',
                    'marqueeBottom' => 'ENGINEERED FOR MOVEMENT • SANJAY BAG HOUSE •',
                    'name' => 'Meridian Commuter Backpack',
                    'spec' => '18oz Waxed Canvas + Saddle Leather Trim',
                    'price' => '₹11,900',
                    'cutout' => "/demo-assets/cutouts/backpack-olive.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('meridian-commuter-leather-backpack'),
                ],
                [
                    'index' => '02',
                    'code' => 'SBH-AT01',
                    'label' => 'TUSCAN ATTACHÉ',
                    'marqueeTop' => 'EXECUTIVE ATTACHÉ • FULL-GRAIN COGNAC HIDE •',
                    'marqueeBottom' => 'HAND-BURNISHED EDGES • SOLID BRASS LOCK •',
                    'name' => 'Sabarmati Attaché Briefcase',
                    'spec' => 'Full-Grain Vegetable-Tanned Tuscan Hide',
                    'price' => '₹14,900',
                    'cutout' => "/demo-assets/cutouts/briefcase-cognac.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('sabarmati-attache-briefcase'),
                ],
                [
                    'index' => '03',
                    'code' => 'SBH-CR02',
                    'label' => 'CABIN SPINNER',
                    'marqueeTop' => 'SILENT TRANSIT • AEROSPACE POLYCARBONATE •',
                    'marqueeBottom' => '360° HINOMOTO WHEELS • INTEGRATED TSA LOCK •',
                    'name' => 'Voyager 55cm Cabin Spinner Pro',
                    'spec' => 'Makrolon® Shell + Silent Hinomoto® Spinners',
                    'price' => '₹12,900',
                    'cutout' => "/demo-assets/cutouts/cabin-roller-obsidian.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('voyager-55cm-cabin-spinner-pro'),
                ],
                [
                    'index' => '04',
                    'code' => 'SBH-WK03',
                    'label' => '48H HOLDALL',
                    'marqueeTop' => 'GRAND TOURER • ESPRESSO NUBUCK & BRASS •',
                    'marqueeBottom' => 'CABIN-APPROVED VOLUME • BUILT FOR DECADES •',
                    'name' => 'Heritage 48-Hour Weekender',
                    'spec' => 'Pebbled Espresso Hide + Cotton Twill Lining',
                    'price' => '₹16,900',
                    'cutout' => "/demo-assets/cutouts/duffel-espresso.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('heritage-48-hour-weekender-holdall'),
                ],
            ];
        @endphp

        <div x-data="{
                 active: 0,
                 paused: false,
                 pieces: @js($heroPieces),
                 timer: null,
                 start() {
                     this.timer = setInterval(() => {
                         if (!this.paused) this.active = (this.active + 1) % this.pieces.length;
                     }, 5800);
                 },
                 select(i) { this.active = i; },
                 next() { this.active = (this.active + 1) % this.pieces.length; },
                 prev() { this.active = (this.active - 1 + this.pieces.length) % this.pieces.length; }
             }"
             x-init="start()"
             @mouseenter="paused = true"
             @mouseleave="paused = false"
             @keydown.arrow-right.window="next()"
             @keydown.arrow-left.window="prev()"
             data-parallax-stage
             class="relative min-h-[96svh] md:min-h-screen w-full overflow-hidden bg-[#101812] text-[#F2F1EC] flex flex-col justify-between pt-28 sm:pt-32 pb-7 border-b border-white/15">

            {{-- Grounded Heritage Olive Studio Grid & Vignette (Zero Freaky Neon) --}}
            <div class="absolute inset-0 pointer-events-none"
                 style="background-image:
                    radial-gradient(circle at 54% 46%, rgba(45, 72, 52, 0.50) 0%, rgba(15, 23, 17, 0.96) 68%),
                    linear-gradient(to right, rgba(255,255,255,0.045) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(255,255,255,0.045) 1px, transparent 1px);
                    background-size: 100% 100%, 96px 96px, 96px 96px;">
            </div>

            {{-- Top Swiss Studio Coordinates Bar (z-30) --}}
            <div class="store-container relative z-30 flex flex-wrap items-center justify-between gap-4 text-[10px] sm:text-[11px] font-tech uppercase tracking-[0.24em] text-white/60">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#D8BE8B] animate-pulse"></span>
                    <span>{{ $c['eyebrow'] ?? 'AHMEDABAD ATELIER // KINETIC EDITION 2026' }}</span>
                </div>
                <div class="hidden md:flex items-center gap-6">
                    <span>23.0225° N, 72.5714° E</span>
                    <span class="text-[#D8BE8B]" x-text="'[ PIECE ' + pieces[active].index + ' / 04 — ' + pieces[active].code + ' ]'"></span>
                </div>
            </div>

            {{-- CENTER STAGE: MOVING OVERSIZED TYPOGRAPHY BEHIND FLOATING CUTOUT BAG --}}
            <div class="relative flex-1 flex items-center justify-center my-4 md:my-2">

                {{-- LAYER 1 (z-10): Giant Counter-Scrolling Kinetic Typography Ribbons BEHIND the Bag --}}
                <div data-parallax-bg class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none space-y-2 md:space-y-4 transition-transform duration-300 ease-out" aria-hidden="true">
                    {{-- Ribbon A: Solid Warm Ivory Scrolling Left --}}
                    <div class="overflow-hidden">
                        <div class="kinetic-marquee-left items-center">
                            @for($r = 0; $r < 2; $r++)
                                <div class="flex items-center gap-8 pr-8">
                                    <span class="kinetic-display text-[clamp(4.2rem,13vw,13.4rem)] text-[#F2F1EC]/[0.92]" x-text="pieces[active].marqueeTop"></span>
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- Ribbon B: Outlined Warm Brass Stroke Scrolling Right --}}
                    <div class="overflow-hidden">
                        <div class="kinetic-marquee-right items-center">
                            @for($r = 0; $r < 2; $r++)
                                <div class="flex items-center gap-8 pr-8">
                                    <span class="kinetic-display text-[clamp(3.8rem,11.5vw,11.8rem)] kinetic-stroke-gold" x-text="pieces[active].marqueeBottom"></span>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- LAYER 2 (z-20): Floating 3D Transparent Cutout Photograph IN FRONT of the Moving Text --}}
                <div class="relative z-20 w-full max-w-[400px] sm:max-w-[480px] lg:max-w-[530px] aspect-[4/4.3] flex items-center justify-center px-4"
                     data-cursor="EXPLORE ↗">
                    <div data-parallax-fg class="w-full h-full relative flex items-center justify-center transition-transform duration-300 ease-out">
                        <div class="absolute bottom-4 w-2/3 h-8 rounded-full bg-black/55 blur-xl pointer-events-none"></div>

                        <template x-for="(piece, idx) in pieces" :key="piece.code">
                            <a :href="piece.url"
                               :data-transition-label="piece.label"
                               x-show="active === idx"
                               x-transition:enter="transition ease-out duration-600"
                               x-transition:enter-start="opacity-0 scale-90 translate-y-6"
                               x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                               x-transition:leave="transition ease-in duration-300 absolute inset-0"
                               x-transition:leave-start="opacity-100 scale-100"
                               x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
                               class="w-full h-full flex items-center justify-center">
                                <img :src="piece.cutout"
                                     :alt="piece.name"
                                     class="max-h-[350px] sm:max-h-[430px] lg:max-h-[485px] w-auto object-contain cutout-levitate">
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            {{-- LAYER 3 (z-30): Foreground Creative Agency HUD + 01..04 Switcher --}}
            <div class="store-container relative z-30 space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                    <div class="lg:col-span-7 space-y-4">
                        <h1>
                            <span class="kinetic-mask">
                                <span class="kinetic-rise kinetic-display text-3xl sm:text-5xl md:text-[3.35rem] text-[#F2F1EC]">
                                    CARRY ENGINEERED
                                </span>
                            </span>
                            <span class="kinetic-mask">
                                <span class="kinetic-rise kinetic-rise-delay-1 kinetic-display text-3xl sm:text-5xl md:text-[3.35rem] text-[#D8BE8B]">
                                    FOR MODERN MOTION.
                                </span>
                            </span>
                        </h1>
                        <p class="text-sm sm:text-base text-white/75 max-w-xl leading-relaxed">
                            {{ $c['subtitle'] ?? 'Full-grain vegetable-tanned hides, silent Hinomoto® cabin shells, and solid brass hardware — crafted in small numbered batches.' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <a :href="pieces[active].url"
                               data-magnetic="0.24"
                               :data-transition-label="pieces[active].label"
                               class="inline-flex items-center gap-3 rounded-full bg-[#F2F1EC] text-[#111813] hover:bg-white px-7 py-3.5 text-xs font-bold uppercase tracking-[0.16em] transition shadow-xl">
                                <span x-text="'Shop ' + pieces[active].label">Shop Piece</span>
                                <span>↗</span>
                            </a>
                            <a href="{{ $c['primary_cta_url'] ?? route('shop') }}"
                               data-magnetic="0.22"
                               data-transition-label="ALL COLLECTIONS"
                               class="inline-flex items-center gap-2.5 rounded-full px-6 py-3.5 text-xs font-bold uppercase tracking-[0.16em] text-white border border-white/25 hover:bg-white/12 transition">
                                <span>{{ $c['primary_cta_text'] ?? 'Full Archive' }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- Crisp Light Defined Spec Card --}}
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl bg-[#F8F8F4] text-[#111813] p-5 sm:p-6 border border-[#D2D7CD] shadow-2xl flex items-center justify-between gap-4">
                            <div class="min-w-0 space-y-1">
                                <div class="flex items-center gap-2 font-tech text-[10px] uppercase tracking-[0.22em] text-[#7A5B28]">
                                    <span x-text="'[ ' + pieces[active].code + ' ]'"></span>
                                    <span>•</span>
                                    <span>SMALL BATCH</span>
                                </div>
                                <h2 class="font-kinetic text-lg sm:text-xl font-extrabold uppercase tracking-tight truncate" x-text="pieces[active].name"></h2>
                                <p class="text-xs text-[#545E56] truncate" x-text="pieces[active].spec"></p>
                            </div>
                            <div class="text-right shrink-0 space-y-2">
                                <p class="font-kinetic text-xl font-extrabold text-[#111813]" x-text="pieces[active].price"></p>
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="prev()" data-magnetic="0.3" class="w-9 h-9 rounded-full border border-[#D2D7CD] bg-white hover:bg-[#141F17] hover:text-white flex items-center justify-center transition cursor-pointer" aria-label="Previous piece">←</button>
                                    <button type="button" @click="next()" data-magnetic="0.3" class="w-9 h-9 rounded-full border border-[#D2D7CD] bg-white hover:bg-[#141F17] hover:text-white flex items-center justify-center transition cursor-pointer" aria-label="Next piece">→</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Interactive 01..04 Kinetic Switcher Strip --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-3 border-t border-white/12">
                    <template x-for="(piece, idx) in pieces" :key="piece.index">
                        <button type="button"
                                @click="select(idx)"
                                class="text-left px-4 py-3 rounded-xl border transition-all duration-300 cursor-pointer flex items-center justify-between gap-2"
                                :class="active === idx
                                    ? 'bg-[#F2F1EC] text-[#111813] border-[#F2F1EC]'
                                    : 'bg-white/[0.04] text-white/70 border-white/12 hover:bg-white/[0.09] hover:text-white'">
                            <div class="min-w-0">
                                <span class="block font-tech text-[10px] tracking-[0.22em] opacity-65" x-text="piece.index + ' // ' + piece.code"></span>
                                <span class="block font-kinetic text-xs sm:text-sm font-extrabold uppercase tracking-tight truncate" x-text="piece.label"></span>
                            </div>
                            <span class="font-tech text-xs" x-text="active === idx ? '●' : '↗'"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

    {{-- =======================================================================
         2. VELOCITY-REACTIVE KINETIC RIBBON + SWISS SPECIFICATION GRID
         ======================================================================= --}}
    @elseif(in_array($sec->section_type, ['trust_badges', 'service_highlights']))
        <div class="bg-[#F8F8F4] dark:bg-[#111A14] border-b border-[#D2D7CD] dark:border-[#263429] overflow-hidden">
            <div class="py-3.5 bg-[#19261C] text-[#F2F1EC] border-b border-white/10 overflow-hidden select-none">
                <div class="kinetic-marquee-left items-center text-[11px] font-tech uppercase tracking-[0.26em]">
                    @for($i = 0; $i < 2; $i++)
                        <div class="flex items-center gap-9 pr-9">
                            <span class="text-[#D8BE8B]">✦</span>
                            <span>FULL-GRAIN VEGETABLE-TANNED LEATHER</span>
                            <span class="text-[#D8BE8B]">✦</span>
                            <span>SILENT 360° HINOMOTO JAPANESE SPINNERS</span>
                            <span class="text-[#D8BE8B]">✦</span>
                            <span>5-YEAR ATELIER CRAFTSMANSHIP WARRANTY</span>
                            <span class="text-[#D8BE8B]">✦</span>
                            <span>COMPLIMENTARY INSURED PAN-INDIA DISPATCH</span>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="store-container">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#D2D7CD] dark:divide-[#263429]">
                    @foreach(($c['items'] ?? []) as $idx => $badge)
                        <div class="py-7 px-4 sm:px-6 first:pl-0 last:pr-0 reveal-up">
                            <div class="flex items-center justify-between font-tech text-[10px] uppercase tracking-[0.24em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2.5">
                                <span>[ SPEC 0{{ $idx + 1 }} ]</span>
                                <span>VERIFIED</span>
                            </div>
                            <h3 class="font-kinetic text-base font-extrabold uppercase tracking-tight">{{ $badge['title'] ?? '' }}</h3>
                            <p class="text-xs theme-muted mt-1.5 leading-relaxed">{{ $badge['desc'] ?? $badge['text'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- =======================================================================
         3. HORIZONTAL SCROLLING COLLECTIONS REEL (Drag + Wheel + Moving Text!)
         ======================================================================= --}}
    @elseif($sec->section_type === 'category_showcase')
        @php $cats = $ex['categories'] ?? collect(); @endphp
        <div x-data="{
                 scrollNext() { this.$refs.catTrack?.scrollBy({ left: 400, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.catTrack?.scrollBy({ left: -400, behavior: 'smooth' }); }
             }"
             class="store-container space-y-10">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-up">
                <div>
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">
                        [ 01 // {{ $c['eyebrow'] ?? 'DEPARTMENTS' }} — DRAG HORIZONTALLY ]
                    </p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl lg:text-7xl">
                        <span>CARRY</span>
                        <span class="kinetic-stroke-dark kinetic-stroke-fill ml-2">ARCHIVES</span>
                    </h2>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="scrollPrev()" data-magnetic="0.28" aria-label="Scroll Left" class="glass-circle-btn w-12 h-12 shadow-sm">←</button>
                    <button type="button" @click="scrollNext()" data-magnetic="0.28" aria-label="Scroll Right" class="glass-circle-btn w-12 h-12 shadow-sm">→</button>
                    <a href="{{ route('shop') }}" data-magnetic="0.22" class="hidden sm:inline-flex btn-luxury-outline !py-3 !px-5">
                        All Departments ↗
                    </a>
                </div>
            </div>

            <div class="space-y-6">
                <div x-ref="catTrack"
                     data-horizontal-reel
                     data-cursor="← DRAG →"
                     class="kinetic-reel gap-6 pb-2">
                    @forelse($cats as $idx => $cat)
                        @php
                            $catCutout = $cat->cutoutImageUrl();
                            $catHasCutout = $catCutout && str_contains($catCutout, '/demo-assets/cutouts/');
                            $catUpper = strtoupper($cat->name);
                        @endphp
                        <a href="{{ route('category.show', $cat->slug) }}"
                           data-transition-label="{{ $catUpper }}"
                           class="kinetic-reel-item w-[295px] sm:w-[355px] lg:w-[385px] group rounded-3xl bg-white dark:bg-[#151F18] border border-[#D2D7CD] dark:border-[#263429] hover:border-[#141F17] overflow-hidden transition-all duration-400 shadow-sm hover:shadow-xl flex flex-col justify-between">

                            <div class="p-5 pb-3 flex items-baseline justify-between border-b border-[#ECEEE8] dark:border-[#223026]">
                                <span class="kinetic-display text-4xl kinetic-stroke-dark kinetic-stroke-fill">0{{ $idx + 1 }}</span>
                                <span class="font-tech text-[10px] uppercase tracking-[0.22em] px-3 py-1 rounded-full bg-[#F2F1EC] dark:bg-[#1E2B21] text-[#141F17] dark:text-[#E6EAE2]">
                                    ARCHIVE 0{{ $idx + 1 }}
                                </span>
                            </div>

                            {{-- Moving Kinetic Word BEHIND Cutout Bag --}}
                            <div class="relative h-[265px] sm:h-[290px] bg-gradient-to-b from-[#F5F4EF] to-[#E5E7DF] dark:from-[#162119] dark:to-[#0E1510] overflow-hidden flex items-center justify-center">
                                <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden" aria-hidden="true">
                                    <div class="kinetic-marquee-left items-center">
                                        @for($k = 0; $k < 2; $k++)
                                            <div class="flex items-center gap-6 pr-6">
                                                <span class="kinetic-display text-6xl text-[#141F17]/[0.09] dark:text-white/[0.08] group-hover:text-[#141F17]/[0.18] transition-colors">{{ $catUpper }}</span>
                                                <span class="kinetic-display text-6xl kinetic-stroke-dark">SBH</span>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                @if($catHasCutout)
                                    <img src="{{ $catCutout }}"
                                         alt="{{ $cat->name }}"
                                         loading="lazy"
                                         class="relative z-20 w-[78%] h-[82%] object-contain cutout-card-shadow">
                                @elseif($cat->image_path)
                                    <img src="{{ $demoAssetUrl($cat->image_path) }}"
                                         alt="{{ $cat->name }}"
                                         loading="lazy"
                                         class="relative z-20 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                @endif
                            </div>

                            <div class="p-5 bg-white dark:bg-[#151F18] border-t border-[#ECEEE8] dark:border-[#223026] flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-kinetic text-xl font-extrabold uppercase tracking-tight truncate">{{ $cat->name }}</h3>
                                    <p class="text-xs theme-muted line-clamp-1 mt-0.5">{{ $cat->description ?: 'Explore handcrafted pieces' }}</p>
                                </div>
                                <span class="w-10 h-10 rounded-full border border-[#D2D7CD] group-hover:bg-[#141F17] group-hover:border-[#141F17] group-hover:text-white flex items-center justify-center shrink-0 transition">↗</span>
                            </div>
                        </a>
                    @empty
                        <div class="w-full text-center text-sm theme-muted py-6">Add categories in Admin → Categories to populate this collection reel.</div>
                    @endforelse
                </div>

                @if($cats->isNotEmpty())
                    <div class="flex items-center gap-4">
                        <span class="font-tech text-[10px] uppercase tracking-[0.24em] theme-muted">01</span>
                        <div class="flex-1 h-[2px] bg-[#D2D7CD] dark:bg-[#263429] rounded-full overflow-hidden">
                            <div data-reel-progress class="h-full bg-[#141F17] dark:bg-[#D8BE8B] transition-all duration-150" style="width: 24%;"></div>
                        </div>
                        <span class="font-tech text-[10px] uppercase tracking-[0.24em] theme-muted">0{{ $cats->count() }}</span>
                    </div>
                @endif
            </div>
        </div>

    {{-- =======================================================================
         4. HORIZONTAL SCROLLING PRODUCT REELS (Featured / Trending / New / Best Sellers / Grid / Carousel)
         ======================================================================= --}}
    @elseif(in_array($sec->section_type, ['featured_products', 'trending_products', 'new_arrivals', 'best_sellers', 'product_carousel', 'product_grid']))
        @php
            $products = $ex['products'] ?? collect();
            $isNew = $sec->section_type === 'new_arrivals';
        @endphp
        <div x-data="{
                 viewMode: 'slider',
                 scrollNext() { this.$refs.prodTrack?.scrollBy({ left: 360, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.prodTrack?.scrollBy({ left: -360, behavior: 'smooth' }); }
             }"
             class="store-container space-y-10">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal-up">
                <div class="space-y-2">
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B]">
                        [ {{ $c['eyebrow'] ?? ($isNew ? 'JUST LANDED' : 'CURATED SIGNATURES') }} ]
                    </p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl lg:text-7xl">
                        <span>{{ $isNew ? 'LATEST' : 'ATELIER' }}</span>
                        <span class="kinetic-stroke-dark kinetic-stroke-fill ml-2">{{ $isNew ? 'EDITIONS' : 'ICONS' }}</span>
                    </h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm theme-muted max-w-xl">{{ $c['subtitle'] }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex items-center p-1 rounded-full bg-white dark:bg-[#151F18] border border-[#D2D7CD] dark:border-[#263429] font-tech text-[10px] uppercase tracking-wider font-bold">
                        <button type="button"
                                @click="viewMode = 'slider'"
                                :class="viewMode === 'slider' ? 'bg-[#141F17] text-white' : 'text-[#545E56]'"
                                class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                            Reel
                        </button>
                        <button type="button"
                                @click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-[#141F17] text-white' : 'text-[#545E56]'"
                                class="px-3.5 py-1.5 rounded-full transition cursor-pointer">
                            Grid
                        </button>
                    </div>

                    <div x-show="viewMode === 'slider'" class="inline-flex items-center gap-2">
                        <button type="button" @click="scrollPrev()" data-magnetic="0.28" aria-label="Previous Products" class="glass-circle-btn w-11 h-11">←</button>
                        <button type="button" @click="scrollNext()" data-magnetic="0.28" aria-label="Next Products" class="glass-circle-btn w-11 h-11">→</button>
                    </div>

                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" data-magnetic="0.22" class="btn-luxury-outline !py-2.5 !px-5">
                            {{ $c['cta_text'] }} ↗
                        </a>
                    @endif
                </div>
            </div>

            @if($products->isEmpty())
                <div class="p-12 rounded-3xl glass-panel-light text-center text-sm theme-muted">
                    No published products match this curation yet.
                </div>
            @else
                <div x-show="viewMode === 'slider'" class="space-y-6">
                    <div x-ref="prodTrack"
                         data-horizontal-reel
                         data-cursor="← DRAG →"
                         class="kinetic-reel gap-6 pb-2">
                        @foreach($products as $prod)
                            <div class="kinetic-reel-item w-[285px] sm:w-[325px] lg:w-[340px]">
                                @include('storefront.partials.product-card', ['product' => $prod])
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="font-tech text-[10px] uppercase tracking-[0.24em] theme-muted">DRAG HORIZONTALLY</span>
                        <div class="flex-1 h-[2px] bg-[#D2D7CD] dark:bg-[#263429] rounded-full overflow-hidden">
                            <div data-reel-progress class="h-full bg-[#141F17] dark:bg-[#D8BE8B] transition-all duration-150" style="width: 26%;"></div>
                        </div>
                        <a href="{{ route('shop') }}" class="font-tech text-[10px] uppercase tracking-[0.24em] font-bold hover:underline">FULL CATALOG ↗</a>
                    </div>
                </div>

                <div x-cloak x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $prod)
                        @include('storefront.partials.product-card', ['product' => $prod])
                    @endforeach
                </div>
            @endif
        </div>

    {{-- =======================================================================
         5. CREATIVE AGENCY KINETIC BENTO MATRIX
         ======================================================================= --}}
    @elseif($sec->section_type === 'bento_showcase')
        @php
            $tiles = $c['tiles'] ?? [];
            $bentoVer = @filemtime(public_path('demo-assets/cutouts/tote-sand.png')) ?: time();
        @endphp
        <div class="store-container space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 reveal-up">
                <div>
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">[ 03 // {{ $c['eyebrow'] ?? 'MATERIAL ARCHITECTURE' }} ]</p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl">
                        <span>CRAFT</span>
                        <span class="kinetic-stroke-dark kinetic-stroke-fill ml-2">MATRIX</span>
                    </h2>
                </div>
                <span class="font-tech text-xs uppercase tracking-[0.2em] theme-muted">[ SMALL-BATCH PRODUCTION // AHMEDABAD ]</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                @if(!empty($tiles[0]))
                    <a href="{{ $tiles[0]['url'] ?? route('shop') }}"
                       data-cursor="EXPLORE ↗"
                       class="lg:col-span-7 group relative min-h-[400px] md:min-h-[490px] rounded-3xl overflow-hidden flex flex-col justify-between p-7 md:p-10 text-white border border-[#D2D7CD] shadow-lg reveal-up">
                        <img src="{{ $demoAssetUrl('/demo-assets/atelier-hero.jpg') }}"
                             alt="{{ $tiles[0]['title'] ?? '' }}"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0D150F]/92 via-[#111B13]/45 to-black/20"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            <span class="font-tech text-[10px] uppercase tracking-[0.24em] px-3.5 py-1.5 rounded-full glass-panel-dark text-[#E6D2A6]">
                                [ 01 // {{ $tiles[0]['tag'] ?? 'ATELIER' }} ]
                            </span>
                            <span class="w-11 h-11 glass-circle-btn-dark">↗</span>
                        </div>

                        <div class="relative z-10 max-w-xl space-y-2.5">
                            <h3 class="kinetic-display text-3xl md:text-5xl leading-[0.95]">{{ $tiles[0]['title'] ?? '' }}</h3>
                            <p class="text-sm text-white/80 leading-relaxed">{{ $tiles[0]['subtitle'] ?? '' }}</p>
                        </div>
                    </a>
                @endif

                <div class="lg:col-span-5 grid grid-cols-1 gap-6">
                    @if(!empty($tiles[1]))
                        <a href="{{ $tiles[1]['url'] ?? route('shop') }}"
                           data-cursor="VIEW ↗"
                           class="group relative min-h-[232px] rounded-3xl overflow-hidden bg-[#141F17] text-[#F2F1EC] p-6 sm:p-7 border border-[#263429] flex items-center justify-between gap-4 reveal-up">
                            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden opacity-45" aria-hidden="true">
                                <div class="kinetic-marquee-left">
                                    <span class="kinetic-display text-6xl kinetic-stroke-gold pr-6">TRANSIT • MODULAR • TRANSIT • MODULAR •</span>
                                </div>
                            </div>
                            <div class="relative z-20 max-w-[58%] space-y-2">
                                <span class="font-tech text-[10px] uppercase tracking-[0.24em] text-[#D8BE8B]">[ 02 // {{ $tiles[1]['tag'] ?? 'TRANSIT' }} ]</span>
                                <h3 class="font-kinetic text-xl sm:text-2xl font-extrabold uppercase leading-tight">{{ $tiles[1]['title'] ?? '' }}</h3>
                                <p class="text-xs text-white/70 line-clamp-2">{{ $tiles[1]['subtitle'] ?? '' }}</p>
                            </div>
                            <img src="/demo-assets/cutouts/sling-obsidian.png?v={{ $bentoVer }}"
                                 alt="Crossbody Sling"
                                 class="relative z-20 w-34 sm:w-40 h-34 sm:h-40 object-contain cutout-card-shadow shrink-0">
                        </a>
                    @endif

                    @if(!empty($tiles[2]))
                        <a href="{{ $tiles[2]['url'] ?? route('shop') }}"
                           data-cursor="VIEW ↗"
                           class="group relative min-h-[232px] rounded-3xl overflow-hidden bg-white dark:bg-[#151F18] p-6 sm:p-7 border border-[#D2D7CD] dark:border-[#263429] hover:border-[#141F17] transition flex items-center justify-between gap-4 reveal-up">
                            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden" aria-hidden="true">
                                <div class="kinetic-marquee-right">
                                    <span class="kinetic-display text-6xl text-[#141F17]/[0.07] dark:text-white/[0.08] pr-6">SCULPTED • ATELIER • SCULPTED • ATELIER •</span>
                                </div>
                            </div>
                            <div class="relative z-20 max-w-[58%] space-y-2">
                                <span class="font-tech text-[10px] uppercase tracking-[0.24em] text-[#7A5B28] dark:text-[#D8BE8B]">[ 03 // {{ $tiles[2]['tag'] ?? 'SCULPTED' }} ]</span>
                                <h3 class="font-kinetic text-xl sm:text-2xl font-extrabold uppercase leading-tight">{{ $tiles[2]['title'] ?? '' }}</h3>
                                <p class="text-xs theme-muted line-clamp-2">{{ $tiles[2]['subtitle'] ?? '' }}</p>
                            </div>
                            <img src="/demo-assets/cutouts/tote-sand.png?v={{ $bentoVer }}"
                                 alt="Sculpted Tote"
                                 class="relative z-20 w-34 sm:w-40 h-34 sm:h-40 object-contain cutout-card-shadow shrink-0">
                        </a>
                    @endif
                </div>
            </div>
        </div>

    {{-- =======================================================================
         6. KINETIC ATELIER DROP + MOVING TEXT BEHIND CONTINENTAL TRUNK
         ======================================================================= --}}
    @elseif($sec->section_type === 'countdown_offer')
        @php
            $trunkVer = @filemtime(public_path('demo-assets/cutouts/trunk-continental.png')) ?: time();
        @endphp
        <div x-data="{
                days: '04', hours: '14', mins: '36', secs: '48',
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
            <div data-parallax-stage class="relative rounded-[2rem] overflow-hidden bg-[#121C15] text-[#F2F1EC] p-8 sm:p-12 lg:p-16 border border-[#263429] shadow-2xl">
                {{-- Giant Moving Kinetic Typography Behind Continental Trunk --}}
                <div data-parallax-bg class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden opacity-55" aria-hidden="true">
                    <div class="kinetic-marquee-left">
                        <span class="kinetic-display text-[clamp(4rem,11vw,10rem)] kinetic-stroke-gold pr-8">
                            PRIVATE ATELIER DROP • PRIVILEGE CODE ATELIER10 • CONTINENTAL TRUNK •
                        </span>
                        <span class="kinetic-display text-[clamp(4rem,11vw,10rem)] kinetic-stroke-gold pr-8">
                            PRIVATE ATELIER DROP • PRIVILEGE CODE ATELIER10 • CONTINENTAL TRUNK •
                        </span>
                    </div>
                </div>

                <div class="relative z-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="inline-block font-tech text-[11px] uppercase tracking-[0.26em] text-[#D8BE8B]">
                            [ {{ $c['eyebrow'] ?? 'LIMITED TIME VAULT' }} ]
                        </span>
                        <h2 class="kinetic-display text-3xl sm:text-5xl lg:text-6xl leading-[0.95]">{{ $c['title'] ?? '' }}</h2>
                        <p class="text-sm sm:text-base text-white/75 max-w-xl leading-relaxed">{{ $c['subtitle'] ?? '' }}</p>

                        <div class="grid grid-cols-4 gap-3 max-w-md pt-2">
                            @foreach(['days' => 'DAYS', 'hours' => 'HRS', 'mins' => 'MIN', 'secs' => 'SEC'] as $key => $lbl)
                                <div class="rounded-2xl bg-white/[0.07] border border-white/15 p-3.5 text-center backdrop-blur-md">
                                    <span class="block font-tech text-2xl sm:text-3xl font-bold text-white" x-text="{{ $key }}">00</span>
                                    <span class="font-tech text-[9px] uppercase tracking-[0.22em] text-[#D8BE8B] mt-1 block">{{ $lbl }}</span>
                                </div>
                            @endforeach
                        </div>

                        @if(!empty($c['cta_text']))
                            <div class="pt-2">
                                <a href="{{ $c['cta_url'] ?? route('shop') }}"
                                   data-magnetic="0.24"
                                   class="inline-flex items-center gap-2.5 rounded-full bg-[#F2F1EC] text-[#111813] hover:bg-white px-7 py-3.5 text-xs font-bold uppercase tracking-[0.16em] transition">
                                    <span>{{ $c['cta_text'] }}</span>
                                    <span>↗</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-5 flex items-center justify-center">
                        @php
                            $trunkExists = \Illuminate\Support\Facades\Schema::hasTable('products')
                                && \App\Models\Product::publishedForStorefront()->where('products.slug', 'grand-continental-75cm-trunk')->exists();
                        @endphp
                        <a href="{{ $trunkExists ? route('product.show', 'grand-continental-75cm-trunk') : route('shop') }}" data-cursor="VIEW ↗" data-parallax-fg class="transition-transform duration-300 ease-out">
                            <img src="/demo-assets/cutouts/trunk-continental.png?v={{ $trunkVer }}"
                                 alt="Grand Continental 75cm Trunk"
                                 loading="lazy"
                                 class="max-h-[330px] sm:max-h-[400px] w-auto object-contain cutout-levitate">
                        </a>
                    </div>
                </div>
            </div>
        </div>

    {{-- =======================================================================
         7. CREATIVE STUDIO HERITAGE MANIFESTO
         ======================================================================= --}}
    @elseif($sec->section_type === 'editorial_story')
        <div class="store-container reveal-up">
            <div class="rounded-3xl bg-white dark:bg-[#151F18] border border-[#D2D7CD] dark:border-[#263429] p-6 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center shadow-sm">
                <div class="lg:col-span-5 relative">
                    <div class="aspect-[4/4] rounded-2xl overflow-hidden border border-[#D2D7CD]">
                        <img src="{{ $demoAssetUrl('/demo-assets/atelier-hero.jpg') }}" alt="Ahmedabad Atelier" class="w-full h-full object-cover hover:scale-105 transition duration-1000">
                    </div>
                    <div class="hidden sm:flex items-center gap-3 absolute -bottom-4 -right-4 px-5 py-3.5 rounded-2xl glass-dock-dark text-white shadow-xl">
                        <span class="kinetic-display text-3xl text-[#E6D2A6]">38+</span>
                        <span class="font-tech text-[10px] uppercase tracking-wider leading-tight text-[#DCE4DD]">Hours of Hand<br>Finishing / Trunk</span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <span class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B]">
                        [ 05 // {{ $c['eyebrow'] ?? 'OUR HERITAGE' }} ]
                    </span>
                    <h2 class="kinetic-display text-3xl sm:text-5xl leading-[0.96]">{{ $c['title'] ?? '' }}</h2>
                    <div class="text-sm sm:text-base theme-muted leading-relaxed space-y-4">
                        {!! $c['body'] ?? '' !!}
                    </div>
                    <div class="pt-4 flex flex-wrap items-center justify-between gap-4 border-t border-[#D2D7CD] dark:border-[#263429]">
                        @if(!empty($c['signature']))
                            <div class="font-kinetic font-extrabold uppercase tracking-wider text-sm">{{ $c['signature'] }}</div>
                        @endif
                        <a href="{{ route('shop') }}" data-magnetic="0.22" class="btn-luxury-primary">
                            Explore Heritage Pieces ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>

    {{-- =======================================================================
         8. HORIZONTAL COLLECTOR DISPATCHES REEL
         ======================================================================= --}}
    @elseif(in_array($sec->section_type, ['testimonials', 'customer_reviews']))
        @php
            $items = $c['items'] ?? [];
            if (empty($items) && !empty($ex['reviews'])) {
                $items = collect($ex['reviews'])->map(fn ($r) => [
                    'quote' => $r->comment,
                    'author' => $r->reviewer_name,
                    'role' => $r->product?->name ?? 'Verified Client',
                    'rating' => $r->rating,
                ])->all();
            }
        @endphp
        <div x-data="{
                 scrollNext() { this.$refs.revTrack?.scrollBy({ left: 380, behavior: 'smooth' }); },
                 scrollPrev() { this.$refs.revTrack?.scrollBy({ left: -380, behavior: 'smooth' }); }
             }"
             class="store-container space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                <div>
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">[ 06 // {{ $c['eyebrow'] ?? 'COLLECTOR VOICES' }} ]</p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl">
                        <span>CLIENT</span>
                        <span class="kinetic-stroke-dark kinetic-stroke-fill ml-2">DISPATCHES</span>
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="scrollPrev()" data-magnetic="0.28" aria-label="Previous Review" class="glass-circle-btn w-11 h-11">←</button>
                    <button type="button" @click="scrollNext()" data-magnetic="0.28" aria-label="Next Review" class="glass-circle-btn w-11 h-11">→</button>
                </div>
            </div>

            <div x-ref="revTrack" data-horizontal-reel data-cursor="← DRAG →" class="kinetic-reel gap-6 pb-3">
                @foreach($items as $idx => $t)
                    <blockquote class="kinetic-reel-item w-[315px] sm:w-[410px] rounded-3xl bg-white dark:bg-[#151F18] border border-[#D2D7CD] dark:border-[#263429] p-7 sm:p-8 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between font-tech text-[11px] text-[#7A5B28] dark:text-[#D8BE8B]">
                                <span>[ DISPATCH 0{{ $idx + 1 }} ]</span>
                                <span>{{ str_repeat('★', (int) ($t['rating'] ?? 5)) }}</span>
                            </div>
                            <p class="text-base sm:text-lg font-medium leading-relaxed">“{{ $t['quote'] ?? '' }}”</p>
                        </div>
                        <footer class="pt-4 border-t border-[#ECEEE8] dark:border-[#223026] flex items-center justify-between">
                            <div>
                                <div class="font-kinetic text-sm font-extrabold uppercase">{{ $t['author'] ?? '' }}</div>
                                <div class="font-tech text-[11px] theme-muted">{{ $t['role'] ?? '' }}</div>
                            </div>
                            <span class="font-tech text-[10px] uppercase tracking-widest text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full">Verified</span>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>

    {{-- =======================================================================
         9. NUMBERED SWISS KINETIC FAQ ACCORDION
         ======================================================================= --}}
    @elseif($sec->section_type === 'faq_accordion')
        @php
            $items = $c['items'] ?? [];
            if (empty($items) && !empty($ex['faqs'])) {
                $items = collect($ex['faqs'])->map(fn ($f) => [
                    'q' => $f->question,
                    'a' => $f->answer,
                ])->all();
            }
        @endphp
        <div class="store-container max-w-4xl space-y-10">
            <div class="reveal-up">
                <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">[ 07 // {{ $c['eyebrow'] ?? 'CONCIERGE CARE' }} ]</p>
                <h2 class="kinetic-display text-4xl sm:text-6xl">
                    <span>ATELIER</span>
                    <span class="kinetic-stroke-dark kinetic-stroke-fill ml-2">FAQ</span>
                </h2>
            </div>
            <div class="border-t border-[#D2D7CD] dark:border-[#263429] reveal-up">
                @foreach($items as $idx => $faq)
                    <div x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }" class="border-b border-[#D2D7CD] dark:border-[#263429]">
                        <button type="button" @click="open = !open" class="w-full py-6 flex items-center justify-between text-left gap-4 group cursor-pointer">
                            <div class="flex items-baseline gap-4">
                                <span class="font-tech text-xs text-[#7A5B28] dark:text-[#D8BE8B]">0{{ $idx + 1 }}</span>
                                <span class="font-kinetic text-lg sm:text-xl font-bold tracking-tight group-hover:translate-x-1.5 transition-transform">{{ $faq['q'] ?? '' }}</span>
                            </div>
                            <span class="w-9 h-9 rounded-full border border-[#D2D7CD] flex items-center justify-center font-tech text-sm shrink-0 transition"
                                  :class="open ? 'bg-[#141F17] text-white border-[#141F17]' : 'bg-white dark:bg-transparent'">+</span>
                        </button>
                        <div x-cloak x-show="open" x-transition class="pb-6 pl-8 sm:pl-10 pr-4 text-sm theme-muted leading-relaxed">
                            {{ $faq['a'] ?? '' }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    {{-- =======================================================================
         10. KINETIC DISPATCH NEWSLETTER SIGNUP
         ======================================================================= --}}
    @elseif($sec->section_type === 'newsletter_signup')
        <div class="store-container reveal-up">
            <div class="rounded-[2rem] bg-[#131E16] text-[#F2F1EC] p-8 sm:p-14 border border-[#263429] shadow-2xl relative overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                    <div class="lg:col-span-7 space-y-3">
                        <span class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#D8BE8B]">[ 08 // {{ $c['eyebrow'] ?? 'PRIVATE LIST' }} ]</span>
                        <h2 class="kinetic-display text-3xl sm:text-5xl leading-[0.95]">{{ $c['title'] ?? '' }}</h2>
                        <p class="text-sm text-white/75 max-w-xl">{{ $c['subtitle'] ?? '' }}</p>
                    </div>
                    <div class="lg:col-span-5">
                        <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-2.5 p-2 rounded-3xl sm:rounded-full bg-white/8 border border-white/18">
                            @csrf
                            <input type="hidden" name="source" value="homepage_builder">
                            <input type="email" name="email" required placeholder="Enter your email address"
                                   class="flex-1 bg-transparent px-5 py-3 text-sm text-white placeholder-white/55 focus:outline-none">
                            <button type="submit" data-magnetic="0.22" class="px-7 py-3 rounded-full bg-[#F2F1EC] text-[#111813] font-tech font-bold text-xs uppercase tracking-[0.14em] hover:bg-white transition cursor-pointer">
                                {{ $c['button_text'] ?? 'Join List' }} ↗
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    {{-- Additional Visual Builder Section Types --}}
    @elseif($sec->section_type === 'hero_slider')
        @php $slides = $c['slides'] ?? []; @endphp
        <div x-data="{ active: 0 }" class="store-container reveal-up">
            <div class="relative overflow-hidden rounded-3xl min-h-[480px] text-white flex items-center shadow-2xl bg-[#131E16]">
                @foreach($slides as $i => $sl)
                    <div x-show="active === {{ $i }}" x-transition.opacity.duration.500ms class="w-full px-8 sm:px-16 py-20 relative">
                        @if(!empty($sl['image_url']))
                            <img src="{{ $demoAssetUrl($sl['image_url']) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50">
                        @endif
                        <div class="relative max-w-2xl space-y-5 p-8 rounded-3xl glass-panel-dark">
                            @if(!empty($sl['eyebrow']))<div class="font-tech text-xs uppercase tracking-[0.22em] text-[#E6D2A6]">{{ $sl['eyebrow'] }}</div>@endif
                            <h2 class="kinetic-display text-4xl sm:text-6xl">{{ $sl['title'] ?? '' }}</h2>
                            <p class="text-base text-[#DCE4DD]">{{ $sl['subtitle'] ?? '' }}</p>
                            @if(!empty($sl['cta_text']))
                                <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="inline-block px-7 py-3.5 rounded-full bg-white text-[#141D16] text-xs font-bold uppercase tracking-wider">{{ $sl['cta_text'] }} ↗</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @elseif(in_array($sec->section_type, ['split_banner', 'hero_split', 'image_with_text']))
        <div class="store-container reveal-up">
            <div class="glass-panel-light rounded-3xl p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="{{ $variant === 'image_left' ? 'lg:order-2' : '' }} space-y-5">
                    @if(!empty($c['eyebrow']))<div class="font-tech text-xs uppercase tracking-[0.22em] text-[#7A5B28]">{{ $c['eyebrow'] }}</div>@endif
                    <h2 class="kinetic-display text-3xl sm:text-5xl">{{ $c['title'] ?? '' }}</h2>
                    <p class="text-base theme-muted leading-relaxed">{{ $c['subtitle'] ?? $c['body'] ?? '' }}</p>
                    @if(!empty($c['cta_text']))
                        <a href="{{ $c['cta_url'] ?? route('shop') }}" class="btn-luxury-primary">{{ $c['cta_text'] }} ↗</a>
                    @endif
                </div>
                <div class="{{ $variant === 'image_left' ? 'lg:order-1' : '' }} aspect-[5/4] overflow-hidden rounded-2xl bg-white border border-[#D2D7CD] p-4">
                    <img src="{{ $demoAssetUrl($c['image_url'] ?? null, '/demo-assets/duffel-espresso.jpg') }}" alt="{{ $c['title'] ?? '' }}" loading="lazy" class="w-full h-full object-contain">
                </div>
            </div>
        </div>

    @elseif($sec->section_type === 'brand_showcase')
        @php $brands = $ex['brands'] ?? collect(); @endphp
        @if($brands->isNotEmpty())
            <div class="store-container space-y-8">
                <div class="reveal-up">
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">[ {{ $c['eyebrow'] ?? 'HOUSE & ATELIERS' }} ]</p>
                    <h2 class="kinetic-display text-3xl sm:text-5xl">{{ $c['title'] ?? 'Trusted Heritage Labels' }}</h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($brands as $br)
                        <a href="{{ route('shop', ['brand' => $br->slug]) }}" class="glass-panel-light rounded-2xl p-6 text-center hover:-translate-y-1 transition flex flex-col items-center justify-center gap-2">
                            @if($br->logoUrl())
                                <img src="{{ $br->logoUrl() }}" alt="{{ $br->name }}" loading="lazy" class="h-9 object-contain">
                            @endif
                            <span class="font-kinetic text-base font-extrabold uppercase tracking-tight">{{ $br->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    @elseif($sec->section_type === 'collection_grid')
        @php $cols = $ex['collections'] ?? collect(); @endphp
        <div class="store-container space-y-8">
            <h2 class="kinetic-display text-3xl sm:text-5xl reveal-up">{{ $c['title'] ?? 'Curated Capsules' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($cols as $idx => $col)
                    <a href="{{ route('collection.show', $col->slug) }}"
                       class="glass-panel-light rounded-3xl reveal-up p-8 flex flex-col justify-between min-h-56 hover:-translate-y-1.5 transition duration-300">
                        <span class="font-tech text-[10px] uppercase tracking-widest text-[#7A5B28]">[ CAPSULE 0{{ $idx + 1 }} ]</span>
                        <div class="space-y-1.5">
                            <h3 class="font-kinetic text-2xl font-extrabold uppercase">{{ $col->name }}</h3>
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
                <h2 class="kinetic-display text-3xl sm:text-5xl">{{ $c['title'] ?? 'Lookbook' }}</h2>
                <span class="font-tech text-xs">{{ $c['handle'] ?? '@sanjaybaghouse' }}</span>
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

    @elseif(in_array($sec->section_type, ['call_to_action', 'promo_banner', 'hero_video']))
        <div class="store-container reveal-up">
            <div class="rounded-3xl bg-[#131E16] text-white p-10 sm:p-16 text-center space-y-5 shadow-2xl">
                @if(!empty($c['eyebrow']))<div class="font-tech text-xs uppercase tracking-[0.22em] text-[#D8BE8B]">{{ $c['eyebrow'] }}</div>@endif
                <h2 class="kinetic-display text-3xl sm:text-5xl max-w-2xl mx-auto">{{ $c['title'] ?? '' }}</h2>
                <p class="text-sm sm:text-base text-white/75 max-w-xl mx-auto">{{ $c['subtitle'] ?? '' }}</p>
                @if(!empty($c['cta_text']))
                    <a href="{{ $c['cta_url'] ?? route('shop') }}" class="inline-block px-8 py-4 rounded-full bg-[#F2F1EC] text-[#111813] font-bold text-xs uppercase tracking-wider">{{ $c['cta_text'] }} ↗</a>
                @endif
            </div>
        </div>
    @endif
</section>
