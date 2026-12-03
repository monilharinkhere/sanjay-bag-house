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
         class="relative overflow-hidden {{ implode(' ', $visClasses) }} {{ in_array($sec->section_type, ['hero_fullscreen', 'hero_slider', 'hero_video', 'trust_badges']) ? '' : $padClass }}"
         style="{{ $inlineStyle }}">

    {{-- =======================================================================
         1. MULTI-POSTER SLIDING CAMPAIGN HEADER STAGE
            4 Full-Bleed Sliding Editorial Posters + Live Progress Filmstrip + Cutout Spotlight!
         ======================================================================= --}}
    @if($sec->section_type === 'hero_fullscreen')
        @php
            $cutoutVer = @filemtime(public_path('demo-assets/cutouts/backpack-olive.png')) ?: time();
            $posterVer = @filemtime(public_path('demo-assets/posters/poster-heritage-atelier.jpg')) ?: time();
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

            $heroPosters = [
                [
                    'index' => '01',
                    'code' => 'SBH-AT01',
                    'edition' => 'POSTER 01 // BOARDROOM & ATELIER',
                    'badge' => 'CODE ATELIER10 • 10% FIRST-ORDER PRIVILEGE',
                    'headlineTop' => 'ARCHITECTURAL',
                    'headlineAccent' => 'LEATHER CRAFT.',
                    'subtitle' => 'Hand-burnished vegetable-tanned Tuscan attachés and 48-hour weekenders crafted in our Ahmedabad studio since 1986.',
                    'label' => 'TUSCAN ATTACHÉ',
                    'marquee' => 'BOARDROOM PRECISION • FULL-GRAIN COGNAC HIDE • EST. 1986 •',
                    'name' => 'Sabarmati Attaché Briefcase',
                    'spec' => 'Full-Grain Vegetable-Tanned Tuscan Hide + Solid Brass',
                    'price' => '₹14,900',
                    'poster' => "/demo-assets/posters/poster-heritage-atelier.jpg?v={$posterVer}",
                    'cutout' => "/demo-assets/cutouts/briefcase-cognac.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('sabarmati-attache-briefcase'),
                ],
                [
                    'index' => '02',
                    'code' => 'SBH-CR02',
                    'edition' => 'POSTER 02 // FIRST-CLASS TRANSIT',
                    'badge' => '5-YEAR STRUCTURAL SHELL & WHEEL WARRANTY',
                    'headlineTop' => 'SILENT 360°',
                    'headlineAccent' => 'CABIN SUITES.',
                    'subtitle' => 'Aerospace German polycarbonate shells trimmed in saddle leather with whisper-quiet Japanese Hinomoto® spinners.',
                    'label' => 'CABIN SPINNER',
                    'marquee' => 'SILENT HINOMOTO® WHEELS • INTEGRATED TSA-008 LOCK •',
                    'name' => 'Voyager 55cm Cabin Spinner Pro',
                    'spec' => 'Makrolon® Ribbed Shell + Leather Corner Guards',
                    'price' => '₹12,900',
                    'poster' => "/demo-assets/posters/poster-grand-tour-luggage.jpg?v={$posterVer}",
                    'cutout' => "/demo-assets/cutouts/cabin-roller-obsidian.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('voyager-55cm-cabin-spinner-pro'),
                ],
                [
                    'index' => '03',
                    'code' => 'SBH-BP05',
                    'edition' => 'POSTER 03 // MODERN URBAN CARRY',
                    'badge' => 'WEATHERPROOF 18OZ WAXED CANVAS & HIDE',
                    'headlineTop' => 'ENGINEERED FOR',
                    'headlineAccent' => 'DAILY MOTION.',
                    'subtitle' => 'Suspended 16-inch workstation vaults, sculpted leather totes, and monsoon-ready commuter rucksacks.',
                    'label' => 'ALPINE RUCKSACK',
                    'marquee' => 'ALPINE RUCKSACK • SCULPTED EVERYDAY TOTES • SMALL BATCH •',
                    'name' => 'Meridian Commuter Backpack',
                    'spec' => '18oz Waxed Heritage Canvas + Saddle Leather Base',
                    'price' => '₹11,900',
                    'poster' => "/demo-assets/posters/poster-commuter-rucksack.jpg?v={$posterVer}",
                    'cutout' => "/demo-assets/cutouts/backpack-olive.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('meridian-commuter-leather-backpack'),
                ],
                [
                    'index' => '04',
                    'code' => 'SBH-WK03',
                    'edition' => 'POSTER 04 // BESPOKE & CORPORATE SUITES',
                    'badge' => 'COMPLIMENTARY BLIND-DEBOSSED MONOGRAMMING',
                    'headlineTop' => 'BESPOKE EXECUTIVE',
                    'headlineAccent' => 'GIFTING EDITIONS.',
                    'subtitle' => 'Custom hot-foil initials, museum-grade presentation boxes, and commissioned travel suites for discerning leaders.',
                    'label' => '48H HOLDALL',
                    'marquee' => 'BESPOKE MONOGRAMMING • CORPORATE COMMISSIONS • AHMEDABAD •',
                    'name' => 'Heritage 48-Hour Weekender',
                    'spec' => 'Pebbled Espresso Hide + Isolated Shoe Tunnel',
                    'price' => '₹16,900',
                    'poster' => "/demo-assets/posters/poster-corporate-bespoke.jpg?v={$posterVer}",
                    'cutout' => "/demo-assets/cutouts/duffel-espresso.png?v={$cutoutVer}",
                    'url' => $heroSlugUrl('heritage-48-hour-weekender-holdall'),
                ],
            ];
        @endphp

        <div x-data="{
                 active: 0,
                 paused: false,
                 touchStartX: 0,
                 pieces: @js($heroPosters),
                 timer: null,
                 start() {
                     this.stop();
                     this.timer = setInterval(() => {
                         if (!this.paused) this.active = (this.active + 1) % this.pieces.length;
                     }, 5800);
                 },
                 stop() {
                     if (this.timer) { clearInterval(this.timer); this.timer = null; }
                 },
                 select(i) {
                     this.active = i;
                     this.start();
                 },
                 next() {
                     this.active = (this.active + 1) % this.pieces.length;
                     this.start();
                 },
                 prev() {
                     this.active = (this.active - 1 + this.pieces.length) % this.pieces.length;
                     this.start();
                 },
                 onTouchStart(e) {
                     this.touchStartX = e.changedTouches?.[0]?.screenX || 0;
                 },
                 onTouchEnd(e) {
                     const dx = (e.changedTouches?.[0]?.screenX || 0) - this.touchStartX;
                     if (Math.abs(dx) > 45) { dx < 0 ? this.next() : this.prev(); }
                 }
             }"
             x-init="start()"
             @mouseenter="paused = true"
             @mouseleave="paused = false"
             @touchstart.passive="onTouchStart($event)"
             @touchend.passive="onTouchEnd($event)"
             @keydown.arrow-right.window="next()"
             @keydown.arrow-left.window="prev()"
             data-parallax-stage
             class="relative min-h-[96svh] lg:min-h-screen w-full overflow-hidden bg-[#0D140F] text-[#F2F1EC] flex flex-col justify-between pt-28 sm:pt-32 pb-7 border-b border-white/15">

            {{-- LAYER 0: FULL-BLEED SLIDING EDITORIAL CAMPAIGN POSTERS WITH KEN BURNS MOTION --}}
            <div class="absolute inset-0 z-0 overflow-hidden">
                <template x-for="(piece, idx) in pieces" :key="'bg-' + piece.code">
                    <div x-show="active === idx"
                         x-transition:enter="transition ease-out duration-900"
                         x-transition:enter-start="opacity-0 scale-105"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-700"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute inset-0">
                        <img :src="piece.poster"
                             :alt="piece.name"
                             :class="active === idx ? 'poster-ken-burns' : ''"
                             class="w-full h-full object-cover object-center">
                    </div>
                </template>

                {{-- Directional Luxury Studio Scrim: crisp contrast for left copy while showcasing right campaign photography --}}
                <div class="absolute inset-0 pointer-events-none"
                     style="background:
                        linear-gradient(95deg, rgba(10, 17, 12, 0.93) 0%, rgba(12, 20, 15, 0.80) 42%, rgba(12, 20, 15, 0.34) 74%, rgba(10, 17, 12, 0.62) 100%),
                        linear-gradient(to top, rgba(10, 17, 12, 0.94) 0%, rgba(10, 17, 12, 0.15) 36%, rgba(10, 17, 12, 0.55) 100%);">
                </div>
            </div>

            {{-- Subtle Kinetic Watermark Ribbon Across Midground --}}
            <div class="absolute inset-x-0 bottom-44 z-10 pointer-events-none select-none overflow-hidden opacity-22" aria-hidden="true">
                <div class="kinetic-marquee-left items-center">
                    @for($r = 0; $r < 2; $r++)
                        <span class="kinetic-display text-[clamp(4rem,10vw,9.5rem)] kinetic-stroke-gold pr-10" x-text="pieces[active].marquee"></span>
                    @endfor
                </div>
            </div>

            {{-- Top Campaign Status & Slide Counter Bar (z-30) --}}
            <div class="store-container relative z-30 flex flex-wrap items-center justify-between gap-4 text-[10px] sm:text-[11px] font-tech uppercase tracking-[0.24em] text-white/75">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-black/40 backdrop-blur-md border border-white/15">
                    <span class="w-2 h-2 rounded-full bg-[#D8BE8B] animate-pulse"></span>
                    <span x-text="pieces[active].edition">{{ $c['eyebrow'] ?? 'SEASONAL CAMPAIGN POSTERS // 2026' }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden md:inline text-[#D8BE8B]" x-text="'[ SLIDING POSTER ' + pieces[active].index + ' / 04 ]'"></span>
                    <div class="inline-flex items-center gap-1.5">
                        <button type="button" @click="prev()" class="w-9 h-9 rounded-full bg-black/45 hover:bg-[#F2F1EC] hover:text-[#111813] border border-white/20 flex items-center justify-center transition cursor-pointer" aria-label="Previous campaign poster">←</button>
                        <button type="button" @click="next()" class="w-9 h-9 rounded-full bg-black/45 hover:bg-[#F2F1EC] hover:text-[#111813] border border-white/20 flex items-center justify-center transition cursor-pointer" aria-label="Next campaign poster">→</button>
                    </div>
                </div>
            </div>

            {{-- CENTER EDITORIAL CAMPAIGN GRID: Dynamic Poster Headline (Left) + Floating Spotlight Piece Card (Right) --}}
            <div class="store-container relative z-30 my-auto py-8 lg:py-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                    {{-- Left Column: Sliding Campaign Poster Copy & Dual CTAs --}}
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#D8BE8B]/18 border border-[#D8BE8B]/45 text-[#E8D2A6] font-tech text-[10px] sm:text-[11px] uppercase tracking-[0.2em] font-bold">
                            <span>✦</span>
                            <span x-text="pieces[active].badge"></span>
                        </div>

                        <h1 class="leading-[0.92]">
                            <span class="block kinetic-display text-4xl sm:text-6xl xl:text-[4.5rem] text-[#F2F1EC] drop-shadow-lg"
                                  x-text="pieces[active].headlineTop">
                                ARCHITECTURAL
                            </span>
                            <span class="block kinetic-display text-4xl sm:text-6xl xl:text-[4.5rem] text-[#D8BE8B] mt-1 drop-shadow-lg"
                                  x-text="pieces[active].headlineAccent">
                                LEATHER CRAFT.
                            </span>
                        </h1>

                        <p class="text-sm sm:text-base lg:text-lg text-white/85 max-w-xl leading-relaxed"
                           x-text="pieces[active].subtitle">
                            {{ $c['subtitle'] ?? 'Full-grain vegetable-tanned hides, silent Hinomoto® cabin shells, and solid brass hardware — crafted in small numbered batches.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3.5 pt-2">
                            <a :href="pieces[active].url"
                               data-magnetic="0.24"
                               :data-transition-label="pieces[active].label"
                               class="inline-flex items-center gap-3 rounded-full bg-[#F2F1EC] text-[#111813] hover:bg-white px-7 py-4 text-xs font-bold uppercase tracking-[0.16em] transition shadow-2xl">
                                <span x-text="'Explore ' + pieces[active].label">Explore Campaign</span>
                                <span>↗</span>
                            </a>
                            <a href="{{ $c['cta_url'] ?? route('shop') }}"
                               data-magnetic="0.22"
                               data-transition-label="ALL COLLECTIONS"
                               class="inline-flex items-center gap-2.5 rounded-full px-6 py-4 text-xs font-bold uppercase tracking-[0.16em] text-white bg-black/35 backdrop-blur-md border border-white/30 hover:bg-white/15 transition">
                                <span>{{ $c['cta_text'] ?? 'Shop Full Catalog' }}</span>
                            </a>
                            <a href="{{ route('collections.index') }}"
                               class="hidden sm:inline-flex items-center gap-2 px-5 py-4 rounded-full text-xs font-tech uppercase tracking-[0.16em] text-[#E8D2A6] hover:text-white transition">
                                <span>Curated Capsules →</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Column: Floating Glass Campaign Piece Spotlight Card --}}
                    <div class="lg:col-span-5 flex justify-start lg:justify-end">
                        <div class="w-full max-w-md rounded-3xl bg-[#101912]/72 backdrop-blur-xl border border-white/18 p-5 sm:p-6 shadow-2xl space-y-4">
                            <div class="flex items-center justify-between text-[10px] font-tech uppercase tracking-[0.22em] text-[#D8BE8B]">
                                <span x-text="'[ FEATURED IN POSTER ' + pieces[active].index + ' ]'"></span>
                                <span x-text="pieces[active].code"></span>
                            </div>

                            <a :href="pieces[active].url" class="relative h-48 sm:h-56 rounded-2xl bg-gradient-to-b from-white/[0.08] to-black/35 border border-white/10 flex items-center justify-center p-4 overflow-hidden group">
                                <img :src="pieces[active].cutout"
                                     :alt="pieces[active].name"
                                     class="max-h-44 sm:max-h-50 w-auto object-contain cutout-levitate group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute bottom-3 right-3 px-3 py-1 rounded-full bg-[#F2F1EC] text-[#111813] font-tech text-[10px] font-bold uppercase tracking-wider">
                                    View Piece ↗
                                </span>
                            </a>

                            <div class="flex items-center justify-between gap-4 pt-1">
                                <div class="min-w-0">
                                    <h2 class="font-kinetic text-lg font-extrabold uppercase tracking-tight text-white truncate" x-text="pieces[active].name"></h2>
                                    <p class="text-xs text-white/70 truncate" x-text="pieces[active].spec"></p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="block font-tech text-[10px] uppercase tracking-widest text-[#D8BE8B]">Atelier Price</span>
                                    <span class="font-kinetic text-xl font-extrabold text-white" x-text="pieces[active].price"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- LAYER 3 (z-30): 4-POSTER SLIDING THUMBNAIL FILMSTRIP WITH LIVE PROGRESS BARS --}}
            <div class="store-container relative z-30 pt-3">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                    <template x-for="(piece, idx) in pieces" :key="'thumb-' + piece.index">
                        <button type="button"
                                @click="select(idx)"
                                class="group relative text-left rounded-2xl overflow-hidden border transition-all duration-300 cursor-pointer p-2.5 sm:p-3 backdrop-blur-md"
                                :class="active === idx
                                    ? 'bg-[#F2F1EC]/95 text-[#111813] border-[#D8BE8B] shadow-xl -translate-y-0.5'
                                    : 'bg-black/45 text-white/80 border-white/15 hover:bg-black/65 hover:border-white/35'">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl overflow-hidden shrink-0 border border-black/10">
                                    <img :src="piece.poster" :alt="piece.label" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="block font-tech text-[9px] uppercase tracking-[0.2em] opacity-70" x-text="'POSTER ' + piece.index"></span>
                                    <span class="block font-kinetic text-xs sm:text-sm font-extrabold uppercase tracking-tight truncate" x-text="piece.label"></span>
                                    <span class="hidden sm:block text-[11px] truncate opacity-75" x-text="piece.name"></span>
                                </div>
                            </div>

                            {{-- Animated Progress Indicator Track --}}
                            <div class="mt-2.5 h-[3px] w-full rounded-full overflow-hidden"
                                 :class="active === idx ? 'bg-[#141F17]/15' : 'bg-white/12'">
                                <template x-if="active === idx">
                                    <div class="h-full bg-[#9E7B42] poster-progress-active"
                                         :class="paused ? 'poster-progress-paused' : ''"></div>
                                </template>
                            </div>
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

    {{-- =======================================================================
         11. MULTI-POSTER HERO SLIDER (Alternative Full-Bleed Sliding Poster Header)
         ======================================================================= --}}
    @elseif($sec->section_type === 'hero_slider')
        @php
            $slides = $c['slides'] ?? [];
            $slideCount = max(1, count($slides));
        @endphp
        <div x-data="{
                 active: 0,
                 paused: false,
                 total: {{ $slideCount }},
                 timer: null,
                 start() {
                     this.timer = setInterval(() => {
                         if (!this.paused && this.total > 1) this.active = (this.active + 1) % this.total;
                     }, 5400);
                 },
                 next() { this.active = (this.active + 1) % this.total; },
                 prev() { this.active = (this.active - 1 + this.total) % this.total; }
             }"
             x-init="start()"
             @mouseenter="paused = true"
             @mouseleave="paused = false"
             class="relative min-h-[82svh] w-full overflow-hidden bg-[#0E1610] text-[#F2F1EC] flex items-end pt-28 pb-10 border-b border-white/15">
            @foreach($slides as $i => $sl)
                <div x-show="active === {{ $i }}"
                     x-transition.opacity.duration.700ms
                     class="absolute inset-0">
                    @if(!empty($sl['image_url']))
                        <img src="{{ $demoAssetUrl($sl['image_url']) }}" alt="{{ $sl['title'] ?? '' }}" class="w-full h-full object-cover poster-ken-burns">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0B120D]/92 via-[#0B120D]/68 to-transparent"></div>
                </div>
            @endforeach

            <div class="store-container relative z-20 w-full space-y-8">
                @foreach($slides as $i => $sl)
                    <div x-show="active === {{ $i }}" x-transition.opacity.duration.500ms class="max-w-2xl space-y-4">
                        @if(!empty($sl['eyebrow']))
                            <div class="font-tech text-xs uppercase tracking-[0.24em] text-[#D8BE8B]">{{ $sl['eyebrow'] }}</div>
                        @endif
                        @if(!empty($sl['badge']))
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#D8BE8B]/20 border border-[#D8BE8B]/40 font-tech text-[10px] uppercase tracking-[0.2em] text-[#EAD5AA]">{{ $sl['badge'] }}</span>
                        @endif
                        <h2 class="kinetic-display text-4xl sm:text-6xl leading-[0.94]">{{ $sl['title'] ?? '' }}</h2>
                        <p class="text-base sm:text-lg text-white/80 max-w-xl">{{ $sl['subtitle'] ?? '' }}</p>
                        @if(!empty($sl['cta_text']))
                            <div class="pt-2">
                                <a href="{{ $sl['cta_url'] ?? route('shop') }}" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-full bg-[#F2F1EC] text-[#111813] text-xs font-bold uppercase tracking-[0.16em] hover:bg-white transition shadow-xl">{{ $sl['cta_text'] }} ↗</a>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="flex items-center justify-between pt-4 border-t border-white/15">
                    <div class="flex items-center gap-2">
                        @foreach($slides as $i => $sl)
                            <button type="button" @click="active = {{ $i }}"
                                    class="h-2 rounded-full transition-all cursor-pointer"
                                    :class="active === {{ $i }} ? 'w-10 bg-[#D8BE8B]' : 'w-2.5 bg-white/35 hover:bg-white/60'"
                                    aria-label="Slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="prev()" class="w-10 h-10 rounded-full border border-white/25 bg-black/40 hover:bg-white hover:text-[#111813] flex items-center justify-center transition cursor-pointer" aria-label="Previous poster">←</button>
                        <button type="button" @click="next()" class="w-10 h-10 rounded-full border border-white/25 bg-black/40 hover:bg-white hover:text-[#111813] flex items-center justify-center transition cursor-pointer" aria-label="Next poster">→</button>
                    </div>
                </div>
            </div>
        </div>

    {{-- =======================================================================
         12. SLIDING CAMPAIGN POSTERS GALLERY (Interactive Multi-Poster Showcase)
         ======================================================================= --}}
    @elseif($sec->section_type === 'poster_carousel')
        @php
            $posters = $c['slides'] ?? [];
            $posterFallbacks = [
                '/demo-assets/posters/poster-heritage-atelier.jpg',
                '/demo-assets/posters/poster-grand-tour-luggage.jpg',
                '/demo-assets/posters/poster-commuter-rucksack.jpg',
                '/demo-assets/posters/poster-corporate-bespoke.jpg',
            ];
        @endphp
        <div x-data="{
                 current: 0,
                 total: {{ max(1, count($posters)) }},
                 paused: false,
                 timer: null,
                 scrollToPoster(idx) {
                     this.current = (idx + this.total) % this.total;
                     const track = this.$refs.posterTrack;
                     if (!track || !track.children[this.current]) return;
                     const card = track.children[this.current];
                     track.scrollTo({ left: card.offsetLeft - track.offsetLeft, behavior: 'smooth' });
                 },
                 next() { this.scrollToPoster(this.current + 1); },
                 prev() { this.scrollToPoster(this.current - 1); },
                 start() {
                     this.timer = setInterval(() => {
                         if (!this.paused && this.total > 1) this.next();
                     }, 4800);
                 }
             }"
             x-init="start()"
             @mouseenter="paused = true"
             @mouseleave="paused = false"
             class="store-container space-y-8">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 reveal-up">
                <div>
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B] mb-2">
                        [ {{ $c['eyebrow'] ?? 'SEASONAL LOOKBOOK POSTERS' }} ]
                    </p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl leading-[0.92]">{{ $c['title'] ?? 'Campaign Editions' }}</h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm sm:text-base theme-muted mt-2 max-w-2xl">{{ $c['subtitle'] }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <div class="hidden sm:flex items-center gap-1.5 mr-2">
                        @foreach($posters as $pIdx => $_p)
                            <button type="button"
                                    @click="scrollToPoster({{ $pIdx }})"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                                    :class="current === {{ $pIdx }} ? 'w-8 bg-[#141F17] dark:bg-[#D8BE8B]' : 'w-2 bg-[#141F17]/25 dark:bg-white/25'"
                                    aria-label="Go to poster {{ $pIdx + 1 }}"></button>
                        @endforeach
                    </div>
                    <button type="button" @click="prev()" class="w-11 h-11 rounded-full border border-[#D2D7CD] bg-white hover:bg-[#141F17] hover:text-white text-[#141F17] flex items-center justify-center transition cursor-pointer shadow-sm" aria-label="Previous campaign poster">←</button>
                    <button type="button" @click="next()" class="w-11 h-11 rounded-full border border-[#D2D7CD] bg-white hover:bg-[#141F17] hover:text-white text-[#141F17] flex items-center justify-center transition cursor-pointer shadow-sm" aria-label="Next campaign poster">→</button>
                </div>
            </div>

            @if($variant === 'dual_billboard')
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($posters as $pIdx => $poster)
                        @php $pImg = $demoAssetUrl($poster['image_url'] ?? null, $posterFallbacks[$pIdx % count($posterFallbacks)]); @endphp
                        <a href="{{ $poster['cta_url'] ?? route('shop') }}"
                           class="group relative aspect-[16/10] rounded-3xl overflow-hidden border border-[#D2D7CD] shadow-xl flex flex-col justify-between p-6 sm:p-8 text-[#F2F1EC] reveal-up">
                            <img src="{{ $pImg }}" alt="{{ $poster['title'] ?? '' }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0C140E]/95 via-[#0C140E]/45 to-black/25"></div>
                            <div class="relative z-10 flex items-center justify-between gap-3">
                                <span class="font-tech text-[10px] uppercase tracking-[0.22em] text-[#E8D2A6]">{{ $poster['tag'] ?? 'ATELIER CAMPAIGN' }}</span>
                                @if(!empty($poster['offer']))
                                    <span class="px-3 py-1 rounded-full bg-[#D8BE8B] text-[#111813] font-tech text-[10px] font-bold uppercase tracking-wider">{{ $poster['offer'] }}</span>
                                @endif
                            </div>
                            <div class="relative z-10 space-y-2">
                                <h3 class="kinetic-display text-2xl sm:text-4xl leading-[0.96]">{{ $poster['title'] ?? '' }}</h3>
                                <p class="text-xs sm:text-sm text-white/80 max-w-md">{{ $poster['subtitle'] ?? '' }}</p>
                                <span class="inline-flex items-center gap-2 pt-2 font-tech text-xs font-bold uppercase tracking-[0.16em] text-[#E8D2A6] group-hover:translate-x-1.5 transition-transform">
                                    {{ $poster['cta_text'] ?? 'Explore Campaign' }} ↗
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div x-ref="posterTrack"
                     class="flex gap-5 overflow-x-auto snap-x snap-mandatory pb-3 -mx-1 px-1"
                     style="scrollbar-width: none;">
                    @foreach($posters as $pIdx => $poster)
                        @php $pImg = $demoAssetUrl($poster['image_url'] ?? null, $posterFallbacks[$pIdx % count($posterFallbacks)]); @endphp
                        <a href="{{ $poster['cta_url'] ?? route('shop') }}"
                           @mouseenter="current = {{ $pIdx }}"
                           class="snap-start shrink-0 w-[88vw] sm:w-[540px] lg:w-[620px] aspect-[16/9.6] relative rounded-3xl overflow-hidden border border-[#D2D7CD] shadow-xl group flex flex-col justify-between p-6 sm:p-8 text-[#F2F1EC]">
                            <img src="{{ $pImg }}"
                                 alt="{{ $poster['title'] ?? '' }}"
                                 loading="lazy"
                                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B130D]/95 via-[#0B130D]/42 to-black/25"></div>

                            <div class="relative z-10 flex items-center justify-between gap-3">
                                <span class="px-3 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/15 font-tech text-[10px] uppercase tracking-[0.22em] text-[#E8D2A6]">
                                    {{ $poster['tag'] ?? ('POSTER 0' . ($pIdx + 1)) }}
                                </span>
                                @if(!empty($poster['offer']))
                                    <span class="px-3.5 py-1 rounded-full bg-[#F2F1EC] text-[#111813] font-tech text-[10px] font-bold uppercase tracking-[0.16em] shadow">
                                        {{ $poster['offer'] }}
                                    </span>
                                @endif
                            </div>

                            <div class="relative z-10 flex items-end justify-between gap-4">
                                <div class="space-y-1.5 max-w-md">
                                    <h3 class="kinetic-display text-2xl sm:text-4xl leading-[0.95] text-white">{{ $poster['title'] ?? '' }}</h3>
                                    <p class="text-xs sm:text-sm text-white/80 line-clamp-2">{{ $poster['subtitle'] ?? '' }}</p>
                                </div>
                                <span class="w-12 h-12 rounded-full bg-[#F2F1EC] text-[#111813] group-hover:bg-[#D8BE8B] flex items-center justify-center font-tech text-base font-bold shrink-0 transition-transform group-hover:scale-105 shadow-lg">
                                    ↗
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    {{-- =======================================================================
         13. AWARDS, DESIGN LAURELS & 40-YEAR HERITAGE RECOGNITION
         ======================================================================= --}}
    @elseif($sec->section_type === 'awards_recognition')
        @php
            $awards = $c['items'] ?? [];
            $awardStats = $c['stats'] ?? [
                ['value' => '1986', 'label' => 'Founded in Ahmedabad'],
                ['value' => '14+', 'label' => 'Design & Craft Honours'],
                ['value' => '1.8L+', 'label' => 'Pieces Crafted & Carried'],
                ['value' => '4.9 ★', 'label' => 'Verified Client Rating'],
            ];
        @endphp
        <div class="store-container">
            <div class="rounded-[2.25rem] bg-[#101912] text-[#F2F1EC] p-7 sm:p-12 lg:p-14 border border-[#26362A] shadow-2xl relative overflow-hidden space-y-10">
                {{-- Subtle radial brass glow --}}
                <div class="absolute -top-28 -right-28 w-96 h-96 rounded-full pointer-events-none"
                     style="background: radial-gradient(circle, rgba(216, 190, 139, 0.16) 0%, transparent 70%);"></div>

                {{-- Header + 40-Year Milestone Counters --}}
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-white/12 pb-9 reveal-up">
                    <div class="lg:col-span-7 space-y-3">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#D8BE8B]/15 border border-[#D8BE8B]/35 font-tech text-[10px] uppercase tracking-[0.24em] text-[#E5CE9F]">
                            <span>★</span>
                            <span>{{ $c['eyebrow'] ?? '40 YEARS OF ACCLAIM // EST. 1986' }}</span>
                        </div>
                        <h2 class="kinetic-display text-4xl sm:text-6xl leading-[0.92] text-[#F2F1EC]">
                            {{ $c['title'] ?? 'Awards & Craft Laurels' }}
                        </h2>
                        <p class="text-sm sm:text-base text-white/75 max-w-2xl leading-relaxed">
                            {{ $c['subtitle'] ?? 'Recognized across India for uncompromising full-grain leatherwork, travel engineering, and bespoke corporate craftsmanship.' }}
                        </p>
                    </div>

                    <div class="lg:col-span-5 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-3">
                        @foreach($awardStats as $st)
                            <div class="rounded-2xl bg-white/[0.045] border border-white/10 px-4 py-3.5">
                                <span class="block kinetic-display text-2xl sm:text-3xl text-[#D8BE8B]">{{ $st['value'] ?? '' }}</span>
                                <span class="block font-tech text-[10px] uppercase tracking-[0.16em] text-white/70 mt-1">{{ $st['label'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 4 Golden Laurel Wreath Award Cards --}}
                <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($awards as $aIdx => $aw)
                        <article class="laurel-card rounded-3xl p-6 flex flex-col justify-between gap-6 reveal-up">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between gap-2">
                                    {{-- Custom Golden Laurel Emblem --}}
                                    <div class="w-12 h-12 rounded-2xl bg-[#D8BE8B]/14 border border-[#D8BE8B]/35 flex items-center justify-center text-[#E5CE9F]">
                                        <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6">
                                            <path d="M9 24C5.5 20.5 5 14 8.5 8.5M23 24C26.5 20.5 27 14 23.5 8.5" stroke-linecap="round"/>
                                            <path d="M7 18.5L10 17M6.8 14L10 13.5M8.2 10L11 10.5M25 18.5L22 17M25.2 14L22 13.5M23.8 10L21 10.5" stroke-linecap="round"/>
                                            <path d="M16 9.5L17.4 12.4L20.6 12.9L18.3 15.1L18.8 18.3L16 16.8L13.2 18.3L13.7 15.1L11.4 12.9L14.6 12.4L16 9.5Z" fill="currentColor" stroke="none"/>
                                            <path d="M12 25.5H20" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#D8BE8B]/18 text-[#E8D2A6] font-tech text-[9px] font-bold uppercase tracking-[0.2em]">
                                            {{ $aw['badge'] ?? 'HONOUR' }}
                                        </span>
                                        <span class="block font-kinetic text-xl font-extrabold text-white mt-0.5">{{ $aw['year'] ?? '2026' }}</span>
                                    </div>
                                </div>

                                <h3 class="font-kinetic text-lg font-extrabold leading-snug text-[#F2F1EC]">
                                    {{ $aw['title'] ?? '' }}
                                </h3>

                                <p class="text-xs text-white/70 leading-relaxed">
                                    {{ $aw['desc'] ?? '' }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-white/10 flex items-center justify-between gap-2 text-[10px] font-tech uppercase tracking-[0.16em] text-[#D8BE8B]">
                                <span class="truncate">{{ $aw['issuer'] ?? 'Design Guild' }}</span>
                                <span>#0{{ $aIdx + 1 }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- =======================================================================
         14. OUR DISTINGUISHED CLIENTS, CORPORATE PARTNERS & COLLECTOR STORIES
         ======================================================================= --}}
    @elseif($sec->section_type === 'our_clients')
        @php
            $clients = $c['clients'] ?? [];
            $stories = $c['stories'] ?? [];
        @endphp
        <div class="store-container space-y-12">
            {{-- Section Header --}}
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 border-b border-[#D2D7CD] pb-7 reveal-up">
                <div class="space-y-2.5 max-w-2xl">
                    <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#7A5B28] dark:text-[#D8BE8B]">
                        [ {{ $c['eyebrow'] ?? 'TRUSTED BY LEADERS & INSTITUTIONS' }} ]
                    </p>
                    <h2 class="kinetic-display text-4xl sm:text-6xl leading-[0.92]">
                        {{ $c['title'] ?? 'Our Clients & Partners' }}
                    </h2>
                    @if(!empty($c['subtitle']))
                        <p class="text-sm sm:text-base theme-muted leading-relaxed">{{ $c['subtitle'] }}</p>
                    @endif
                </div>

                <div class="shrink-0">
                    <a href="{{ $c['cta_url'] ?? route('contact') }}"
                       data-magnetic="0.2"
                       class="btn-luxury-primary">
                        <span>{{ $c['cta_text'] ?? 'Corporate & Bulk Gifting Concierge' }}</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>

            {{-- Infinite Sliding Institutional Client Ticker --}}
            @if(!empty($clients))
                <div class="rounded-2xl bg-[#131E16] text-[#F2F1EC] py-4 border border-[#243428] overflow-hidden select-none">
                    <div class="kinetic-marquee-left items-center">
                        @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                            <div class="flex items-center gap-8 pr-8">
                                @foreach($clients as $cl)
                                    <div class="inline-flex items-center gap-3 whitespace-nowrap">
                                        <span class="w-7 h-7 rounded-lg bg-[#D8BE8B]/18 border border-[#D8BE8B]/40 font-tech text-[10px] font-bold text-[#E8D2A6] flex items-center justify-center">
                                            {{ $cl['initials'] ?? 'SBH' }}
                                        </span>
                                        <span class="font-kinetic text-sm font-bold uppercase tracking-wider text-white">{{ $cl['name'] ?? '' }}</span>
                                        <span class="font-tech text-[10px] uppercase tracking-[0.18em] text-[#D8BE8B]">• {{ $cl['commissioned'] ?? 'Partner' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            @endif

            {{-- 8 Architectural Client & Partner Crest Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($clients as $cl)
                    <div class="vibrant-card p-6 flex flex-col justify-between gap-5 reveal-up group hover:-translate-y-1">
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-[#141F17] text-[#E6D0A1] font-kinetic text-sm font-extrabold tracking-wider flex items-center justify-center shadow-md group-hover:bg-[#7A5B28] transition-colors">
                                {{ $cl['initials'] ?? 'SBH' }}
                            </div>
                            @if(!empty($cl['commissioned']))
                                <span class="px-2.5 py-1 rounded-full bg-[#F1EFE7] border border-[#D2D7CD] font-tech text-[10px] font-bold uppercase tracking-wider text-[#141F17]">
                                    {{ $cl['commissioned'] }}
                                </span>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-kinetic text-base sm:text-lg font-extrabold tracking-tight text-[#111813] leading-snug">
                                {{ $cl['name'] ?? '' }}
                            </h3>
                            <p class="text-xs theme-muted font-medium">{{ $cl['sector'] ?? '' }}</p>
                        </div>

                        <div class="pt-3 border-t border-[#E6E8E1] flex items-center justify-between text-[10px] font-tech uppercase tracking-[0.16em] text-[#7A5B28]">
                            <span>{{ $cl['location'] ?? 'India' }}</span>
                            <span>VERIFIED PARTNER ✓</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Collector & Executive Patron Voices --}}
            @if($variant !== 'logos_only' && !empty($stories))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                    @foreach($stories as $st)
                        <article class="glass-panel-light rounded-3xl p-7 flex flex-col justify-between gap-6 reveal-up border border-[#D2D7CD]">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex gap-1 text-[#9E7B42] text-sm">
                                        @for($s = 0; $s < ($st['rating'] ?? 5); $s++)<span>★</span>@endfor
                                    </div>
                                    @if(!empty($st['piece']))
                                        <span class="font-tech text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full bg-white border border-[#D2D7CD] text-[#545E56]">
                                            {{ $st['piece'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm sm:text-base leading-relaxed font-medium text-[#111813]">
                                    “{{ $st['quote'] ?? '' }}”
                                </p>
                            </div>

                            <div class="pt-4 border-t border-[#D2D7CD] flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-kinetic font-extrabold text-sm uppercase tracking-wider text-[#111813]">{{ trim($st['author'] ?? '') }}</div>
                                    <div class="font-tech text-[11px] theme-muted">{{ $st['role'] ?? '' }}</div>
                                </div>
                                <span class="w-8 h-8 rounded-full bg-[#141F17] text-[#D8BE8B] flex items-center justify-center font-tech text-xs" title="Verified Client">✓</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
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
