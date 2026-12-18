<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          storeDark: localStorage.getItem('store_dark') !== null
              ? localStorage.getItem('store_dark') === 'true'
              : '{{ $activeTheme['tokens']['appearance_mode'] ?? 'light' }}' === 'dark',
          scrolled: false,
          searchQuery: '',
          searchResults: [],
          searchBusy: false,
          couponInput: '',
          toggleStoreTheme() {
              this.storeDark = !this.storeDark;
              localStorage.setItem('store_dark', this.storeDark);
          },
          async liveSearch() {
              if (this.searchQuery.trim().length < 2) { this.searchResults = []; return; }
              this.searchBusy = true;
              try {
                  const r = await fetch('/api/search-suggest?q=' + encodeURIComponent(this.searchQuery), { headers: { Accept: 'application/json' } });
                  if (r.ok) this.searchResults = await r.json();
              } finally {
                  this.searchBusy = false;
              }
          }
      }"
      x-init="scrolled = window.scrollY > 44; window.addEventListener('scroll', () => { scrolled = window.scrollY > 44 }, { passive: true })"
      :class="{ 'store-dark dark': storeDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = trim($__env->yieldContent('meta_title')) ?: ($siteSettings['seo_default_title'] ?? $siteSettings['store_name']);
        $pageDesc = trim($__env->yieldContent('meta_description')) ?: ($siteSettings['seo_default_description'] ?? $siteSettings['store_description']);
        $canonicalUrl = trim($__env->yieldContent('canonical_url')) ?: url()->current();
        $ogImage = trim($__env->yieldContent('og_image')) ?: ($siteSettings['seo_og_image'] ?: asset('images/brand/nsb6-og.png'));
        $faviconUrl = $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png');
        $headerLogoUrl = $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png');
        $footerLogoUrl = $siteSettings['logo_dark_path'] ?: ($siteSettings['logo_path'] ?: asset('images/brand/nsb6-stacked.png'));
        $isFullBleedHero = trim($__env->yieldContent('full_bleed_hero')) === '1';
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @if(!empty($siteSettings['google_search_console_verification']))
        <meta name="google-site-verification" content="{{ $siteSettings['google_search_console_verification'] }}">
    @endif

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteSettings['store_name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Kinetic Agency Display & Technical Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! $themeCssVariables ?? '' !!}</style>

    @stack('seo')

    @if(!empty($siteSettings['google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
        </script>
    @endif
</head>
<body class="storefront-body min-h-screen flex flex-col selection:bg-[#141F17] selection:text-[#F2F1EC]"
      x-data="{ toasts: [] }"
      @toast.window="toasts.push($event.detail); setTimeout(() => { toasts = toasts.filter(t => t.id !== $event.detail.id) }, 3800)">

@php
    $hasTables = \Illuminate\Support\Facades\Schema::hasTable('navigation_menus');
    $headerMenu = $hasTables ? \App\Models\NavigationMenu::with('rootItems.children')->where('location', 'header_primary')->first() : null;
    $footerCol1 = $hasTables ? \App\Models\NavigationMenu::with('rootItems')->where('location', 'footer_col_1')->first() : null;
    $footerCol2 = $hasTables ? \App\Models\NavigationMenu::with('rootItems')->where('location', 'footer_col_2')->first() : null;
    $navCategories = \Illuminate\Support\Facades\Schema::hasTable('categories')
        ? \App\Models\Category::visible()->whereNull('parent_id')->with('children')->orderBy('sort_order')->take(6)->get()
        : collect();
    $promoBar = \Illuminate\Support\Facades\Schema::hasTable('promotional_banners')
        ? \App\Models\PromotionalBanner::activeNow()->where('placement', 'announcement_bar')->first()
        : null;

    $initialCartData = app()->bound(\App\Services\CartService::class)
        ? app(\App\Services\CartService::class)->summaryPayload()
        : null;
    $wishlistCnt = \Illuminate\Support\Facades\Schema::hasTable('wishlists')
        ? \App\Models\Wishlist::when(auth()->check(), fn($q) => $q->where('user_id', auth()->id()), fn($q) => $q->where('session_id', session()->getId()))->count()
        : 0;
@endphp

@if($initialCartData)
<script>
    window.__INITIAL_CART__ = @json($initialCartData);
    window.__INITIAL_WISHLIST_COUNT__ = {{ (int) $wishlistCnt }};
</script>
@endif

{{-- Creative Page Shutter Wipe (Kinetic Agency Transitions) --}}
<div id="kinetic-page-shutter" class="page-shutter shutter-enter-start no-print" aria-hidden="true">
    <div class="text-center px-6">
        <img src="{{ asset('images/brand/nsb6-mark.png') }}" alt="" class="h-14 sm:h-16 w-auto mx-auto mb-4 object-contain drop-shadow-[0_6px_24px_rgba(216,190,139,0.28)]">
        <p class="font-tech text-[11px] uppercase tracking-[0.32em] text-[#D8BE8B] mb-3">[ NSB6 // QUALITY WITHOUT COMPROMISE ]</p>
        <p id="kinetic-shutter-label" class="kinetic-display text-3xl sm:text-5xl md:text-6xl text-[#F2F1EC]">{{ $siteSettings['store_name'] }}</p>
    </div>
</div>

{{-- Custom Cursor-Responsive Follower Pill --}}
<div id="agency-cursor" class="agency-cursor no-print" style="opacity: 0;" aria-hidden="true">
    <span id="agency-cursor-text"></span>
</div>

{{-- =========================================================================
     FLOATING SWISS CREATIVE-AGENCY NAVIGATION DOCK
     ========================================================================= --}}
<div class="{{ $isFullBleedHero ? 'fixed top-0 inset-x-0 z-50' : 'sticky top-0 z-50 pt-3 pb-2' }} transition-all duration-500 pointer-events-none no-print">

    @if($promoBar || (!empty($siteSettings['announcement_enabled']) && !empty($siteSettings['announcement_text'])))
        <div x-show="!scrolled"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="pointer-events-auto {{ $isFullBleedHero ? 'bg-[#0C130E]/80 backdrop-blur-md text-[#EAEFE9] border-b border-white/10' : 'mx-auto max-w-[1400px] mb-2 rounded-full bg-[#141F17] text-[#F2F1EC]' }} font-tech text-[10px] tracking-[0.22em] uppercase py-2 px-4 text-center">
            @if($promoBar)
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#D8BE8B] mr-2 align-middle"></span>
                <span>{{ $promoBar->title }}</span>
                @if($promoBar->cta_url)
                    <a href="{{ $promoBar->cta_url }}" class="inline-block ml-2.5 underline text-[#E6D2A6]">{{ $promoBar->cta_text ?: 'EXPLORE ↗' }}</a>
                @endif
            @else
                <a href="{{ $siteSettings['announcement_url'] ?: route('shop') }}" class="inline-flex items-center gap-2 hover:opacity-90 transition">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D8BE8B]"></span>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                    <span class="hidden sm:inline text-[#E6D2A6] underline">DISCOVER ↗</span>
                </a>
            @endif
        </div>
    @endif

    <div class="store-container {{ $isFullBleedHero ? 'pt-3 sm:pt-4' : '' }}">
        <header :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                    ? 'glass-dock-dark text-white'
                    : 'glass-dock-light text-[#111813] dark:text-[#F2F4F0]'"
                class="pointer-events-auto rounded-full px-4 sm:px-6 h-16 sm:h-[70px] flex items-center justify-between gap-4 transition-all duration-500">

            {{-- Left: Mobile Menu + Studio Mark --}}
            <div class="flex items-center gap-3 shrink-0">
                <button @click="$store.commerce.mobileMenuOpen = true"
                        class="lg:hidden p-2 -ml-1 rounded-full hover:bg-white/15 transition cursor-pointer"
                        aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h11"/></svg>
                </button>

                <a href="{{ route('home') }}" data-magnetic="0.18" data-transition-label="{{ strtoupper($siteSettings['store_name']) }}" class="flex items-center gap-3 group">
                    @if(!empty($headerLogoUrl))
                        <span :class="(storeDark || ({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled))
                                  ? 'bg-transparent border-transparent px-1 py-0.5'
                                  : 'bg-[#0E1510] border-[#D8BE8B]/35 shadow-sm px-3.5 py-1.5'"
                              class="inline-flex items-center rounded-full border transition-all duration-300">
                            <img src="{{ $headerLogoUrl }}"
                                 alt="{{ $siteSettings['store_name'] }}"
                                 class="h-8 sm:h-9 w-auto max-w-[170px] sm:max-w-[210px] object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.4)] transition-transform duration-300 group-hover:scale-[1.02]">
                        </span>
                    @else
                        <span :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                                  ? 'bg-[#F2F1EC] text-[#111813]'
                                  : 'bg-[#141F17] text-[#F2F1EC]'"
                              class="hidden sm:flex w-9 h-9 rounded-full items-center justify-center font-tech text-[11px] font-bold tracking-wider transition-transform duration-300 group-hover:rotate-12">
                            NSB6
                        </span>
                        <div class="leading-none">
                            <span class="font-kinetic text-base sm:text-lg font-extrabold tracking-[-0.03em] uppercase block">
                                {{ $siteSettings['store_name'] }}
                            </span>
                            <span class="block font-tech text-[9px] uppercase tracking-[0.24em] opacity-65 mt-0.5">
                                QUALITY WITHOUT COMPROMISE
                            </span>
                        </div>
                    @endif
                </a>
            </div>

            {{-- Center: Kinetic Studio Navigation + Mega Menu --}}
            <nav class="hidden lg:flex items-center gap-5 xl:gap-6 text-[11px] uppercase tracking-[0.16em] font-bold">
                @if($headerMenu && $headerMenu->rootItems->isNotEmpty())
                    @foreach($headerMenu->rootItems as $item)
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative py-5">
                            <a href="{{ $item->url }}"
                               data-magnetic="0.2"
                               data-transition-label="{{ strtoupper($item->label) }}"
                               @if($item->open_in_new_tab) target="_blank" @endif
                               class="nav-link-vibrant inline-flex items-center gap-1.5 opacity-90 hover:opacity-100 transition">
                                <span>{{ $item->label }}</span>
                                @if($item->badge_text)
                                    <span class="px-2 py-0.5 font-tech text-[9px] rounded-full bg-[#9E7B42] text-white">{{ $item->badge_text }}</span>
                                @endif
                                @if($item->children->isNotEmpty() || $item->is_mega_menu)
                                    <svg class="w-3 h-3 opacity-65" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>

                            @if($item->is_mega_menu && $navCategories->isNotEmpty())
                                <div x-cloak x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="fixed left-4 right-4 max-w-[1360px] mx-auto top-24 glass-panel-light rounded-3xl p-7 text-[#111813] dark:text-[#F2F4F0] z-50">
                                    <div class="grid grid-cols-4 gap-6 normal-case tracking-normal">
                                        @foreach($navCategories->take(4) as $idx => $mCat)
                                            @php
                                                $mCutout = $mCat->cutoutImageUrl();
                                                $mHasCutout = $mCutout && str_contains($mCutout, '/demo-assets/cutouts/');
                                            @endphp
                                            <a href="{{ route('category.show', $mCat->slug) }}"
                                               data-transition-label="{{ strtoupper($mCat->name) }}"
                                               class="group block p-4 rounded-2xl border border-[#E5E8E0] dark:border-[#263429] hover:border-[#141F17] transition bg-[#F8F8F4] dark:bg-[#121A14]">
                                                <div class="flex items-center justify-between font-tech text-[10px] text-[#7A5B28] mb-2">
                                                    <span>[ 0{{ $idx + 1 }} ]</span>
                                                    <span>EXPLORE ↗</span>
                                                </div>
                                                <div class="aspect-[4/3.5] rounded-xl overflow-hidden bg-gradient-to-b from-[#F5F4EF] to-[#E6E8E0] mb-3 flex items-center justify-center p-3">
                                                    @if($mHasCutout)
                                                        <img src="{{ $mCutout }}" alt="{{ $mCat->name }}" class="w-4/5 h-4/5 object-contain cutout-card-shadow" loading="lazy">
                                                    @elseif($mCat->imageUrl())
                                                        <img src="{{ $mCat->imageUrl() }}" alt="{{ $mCat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                                    @endif
                                                </div>
                                                <div class="font-kinetic text-base font-extrabold uppercase">{{ $mCat->name }}</div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif($item->children->isNotEmpty())
                                <div x-cloak x-show="open" x-transition.opacity.duration.150ms
                                     class="absolute left-0 top-full w-56 glass-panel-light rounded-2xl py-2.5 text-[#111813] dark:text-white z-50 normal-case tracking-normal">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->url }}" class="block px-4 py-2 text-sm hover:bg-[#ECEEE8] dark:hover:bg-white/10 transition">{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <a href="{{ route('shop') }}" data-magnetic="0.2" class="nav-link-vibrant">Shop All</a>
                    @foreach($navCategories->take(3) as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" data-magnetic="0.2" class="nav-link-vibrant">{{ $cat->name }}</a>
                    @endforeach
                    <a href="{{ route('blog.index') }}" data-magnetic="0.2" class="nav-link-vibrant">Journal</a>
                @endif
            </nav>

            {{-- Right: Studio Controls + Magnetic Bag Pill --}}
            <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                <button @click="$store.commerce.searchOpen = true; $nextTick(() => document.getElementById('predictive-search-input')?.focus())"
                        data-magnetic="0.26"
                        class="w-9 h-9 rounded-full flex items-center justify-center hover:bg-black/8 dark:hover:bg-white/15 transition cursor-pointer"
                        aria-label="Search">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </button>

                <button @click="toggleStoreTheme()"
                        data-magnetic="0.26"
                        class="hidden sm:flex w-9 h-9 rounded-full items-center justify-center hover:bg-black/8 dark:hover:bg-white/15 transition cursor-pointer"
                        aria-label="Toggle Light/Dark">
                    <svg x-show="!storeDark" class="w-[17px] h-[17px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
                    <svg x-cloak x-show="storeDark" class="w-[17px] h-[17px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                </button>

                <a href="{{ route('wishlist.index') }}"
                   data-magnetic="0.26"
                   data-transition-label="SAVED ARCHIVE"
                   class="relative w-9 h-9 rounded-full flex items-center justify-center hover:bg-black/8 dark:hover:bg-white/15 transition"
                   aria-label="Wishlist">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                    <span x-cloak x-show="$store.commerce.wishlistCount > 0"
                          x-text="$store.commerce.wishlistCount"
                          class="absolute -top-0.5 -right-0.5 min-w-4 h-4 px-1 rounded-full bg-[#9E7B42] text-white font-tech text-[9px] font-bold flex items-center justify-center"></span>
                </a>

                <a href="{{ auth()->check() ? (auth()->user()->isStaff() ? route('admin.dashboard') : route('account.dashboard')) : route('login') }}"
                   data-magnetic="0.24"
                   class="hidden sm:flex w-9 h-9 rounded-full items-center justify-center hover:bg-black/8 dark:hover:bg-white/15 transition"
                   aria-label="Account">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </a>

                <button @click="$store.commerce.cartOpen = true"
                        data-magnetic="0.22"
                        :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                            ? 'bg-[#F2F1EC] text-[#111813] hover:bg-white'
                            : 'bg-[#141F17] text-[#F2F1EC] hover:bg-[#283C2C]'"
                        class="ml-1 pl-3.5 pr-2.5 py-1.5 rounded-full inline-flex items-center gap-2 font-tech text-[11px] font-bold uppercase tracking-[0.12em] transition cursor-pointer"
                        aria-label="Open Bag">
                    <span class="hidden sm:inline">BAG</span>
                    <span class="min-w-[22px] h-[22px] px-1.5 rounded-full bg-[#9E7B42] text-white text-[10px] font-bold flex items-center justify-center" x-text="$store.commerce.cart.count || 0">0</span>
                </button>
            </div>
        </header>
    </div>
</div>

@if(session('success') || session('status') || session('error'))
    <div class="store-container {{ $isFullBleedHero ? 'pt-28' : 'pt-4' }} no-print">
        @if(session('success') || session('status'))
            <div class="px-5 py-3.5 glass-panel-light rounded-2xl text-sm flex items-center justify-between">
                <span>{{ session('success') ?? session('status') }}</span>
                <span class="font-tech text-xs text-emerald-800">[ OK ]</span>
            </div>
        @endif
        @if(session('error'))
            <div class="px-5 py-3.5 rounded-2xl border border-rose-300 bg-rose-50/95 text-rose-900 text-sm">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif

<main class="flex-1">
    @yield('content')
</main>

{{-- =========================================================================
     CREATIVE AGENCY KINETIC TYPOGRAPHY FOOTER
     ========================================================================= --}}
<footer class="relative overflow-hidden bg-[#0E1610] text-[#F2F1EC] border-t border-white/10 mt-24 no-print">

    {{-- Monumental Oversized Moving Kinetic Footer Wordmark --}}
    <div class="py-8 md:py-11 border-b border-white/10 overflow-hidden select-none">
        <div class="kinetic-marquee-left items-center">
            @for($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-8 pr-8">
                    <span class="kinetic-display text-[clamp(3.2rem,9.5vw,9.5rem)] text-[#F2F1EC]">{{ strtoupper($siteSettings['store_name']) }}</span>
                    <span class="font-tech text-xs uppercase tracking-[0.28em] px-4 py-2 rounded-full border border-[#D8BE8B]/40 text-[#D8BE8B]">EST. 1986</span>
                    <span class="kinetic-display text-[clamp(3.2rem,9.5vw,9.5rem)] kinetic-stroke-gold">CARRY ARCHITECTURE</span>
                    <span class="font-tech text-xs uppercase tracking-[0.28em] px-4 py-2 rounded-full border border-white/20 text-white/75">AHMEDABAD • INDIA</span>
                </div>
            @endfor
        </div>
    </div>

    <div class="store-container py-14 lg:py-18 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-4 space-y-4">
            <div class="font-tech text-[10px] uppercase tracking-[0.26em] text-[#D8BE8B]">[ 00 // STUDIO MANIFESTO ]</div>
            @if(!empty($footerLogoUrl))
                <a href="{{ route('home') }}" class="inline-block py-1 group">
                    <img src="{{ $footerLogoUrl }}"
                         alt="{{ $siteSettings['store_name'] ?: 'Sanjay Bag House' }}"
                         class="h-24 sm:h-28 w-auto object-contain drop-shadow-[0_8px_24px_rgba(0,0,0,0.45)] transition-transform duration-300 group-hover:scale-[1.02]">
                </a>
            @endif
            <div class="font-kinetic text-xl tracking-tight uppercase text-[#F7F7F3] font-extrabold">{{ $siteSettings['store_name'] ?: 'Sanjay Bag House' }}</div>
            @if(!empty($siteSettings['footer_about']))
                <p class="text-sm text-[#B5C1B6] leading-relaxed max-w-sm">{{ $siteSettings['footer_about'] }}</p>
            @endif
            @php
                $addrLine = implode(', ', array_filter([
                    $siteSettings['business_address_line1'] ?? '',
                    trim(($siteSettings['business_city'] ?? '') . ' ' . ($siteSettings['business_postal_code'] ?? '')),
                ]));
                $contactLine = implode(' · ', array_filter([
                    $siteSettings['support_phone'] ?? '',
                    $siteSettings['store_email'] ?? '',
                ]));
            @endphp
            @if($addrLine !== '' || $contactLine !== '')
                <div class="font-tech text-[11px] text-[#93A295] space-y-1.5 pt-2">
                    @if($addrLine !== '')<div>{{ $addrLine }}</div>@endif
                    @if($contactLine !== '')<div>{{ $contactLine }}</div>@endif
                </div>
            @endif
        </div>

        <div class="lg:col-span-2 space-y-3">
            <div class="font-tech text-[11px] uppercase tracking-[0.22em] text-[#D8BE8B] font-bold">[ 01 // {{ $footerCol1?->name ?? 'ARCHIVES' }} ]</div>
            <ul class="space-y-2.5 text-sm text-[#C4CEC5]">
                @if($footerCol1 && $footerCol1->rootItems->isNotEmpty())
                    @foreach($footerCol1->rootItems as $fi)
                        <li><a href="{{ $fi->url }}" class="hover:text-white transition">{{ $fi->label }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('shop') }}" class="hover:text-white transition">All Carry Pieces</a></li>
                    @foreach($navCategories->take(4) as $fc)
                        <li><a href="{{ route('category.show', $fc->slug) }}" class="hover:text-white transition">{{ $fc->name }}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-3">
            <div class="font-tech text-[11px] uppercase tracking-[0.22em] text-[#D8BE8B] font-bold">[ 02 // {{ $footerCol2?->name ?? 'CONCIERGE' }} ]</div>
            <ul class="space-y-2.5 text-sm text-[#C4CEC5]">
                <li><a href="{{ route('order.track') }}" class="hover:text-white transition">Track Your Order</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-white transition">Craftsmanship &amp; FAQs</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact &amp; Boutique</a></li>
                <li><a href="{{ route('page.show', 'shipping-policy') }}" class="hover:text-white transition">Shipping &amp; Delivery Policy</a></li>
                <li><a href="{{ route('page.show', 'return-and-refund-policy') }}" class="hover:text-white transition">Returns &amp; Warranty</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-4">
            <div class="font-tech text-[11px] uppercase tracking-[0.22em] text-[#D8BE8B] font-bold">[ 03 // DISPATCHES ]</div>
            <p class="text-sm text-[#B5C1B6]">Private invitations to numbered releases and seasonal trunk shows.</p>
            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex items-center gap-2 bg-white/8 border border-white/18 rounded-full p-1.5">
                @csrf
                <input type="hidden" name="source" value="footer">
                <input type="email" name="email" required placeholder="Enter your email"
                       class="bg-transparent text-sm flex-1 px-3.5 py-1.5 focus:outline-none text-white placeholder-[#94A396]">
                <button type="submit" class="px-4 py-2 rounded-full bg-[#F2F1EC] text-[#111813] font-tech text-[11px] uppercase tracking-wider font-bold hover:bg-white transition cursor-pointer">JOIN ↗</button>
            </form>
        </div>
    </div>

    @php
        $devCredit = $settingsService->developerCreditConfig();
    @endphp
    <div class="border-t border-white/10">
        <div class="store-container py-6 flex flex-col lg:flex-row items-center justify-between gap-4 font-tech text-[11px] uppercase tracking-[0.16em] text-[#88968A]">
            <div>{{ $siteSettings['footer_copyright'] ?: ('© ' . date('Y') . ' ' . ($siteSettings['store_name'] ?: 'Sanjay Bag House') . '.') }}</div>

            @if(!empty($devCredit['should_render']) && ($devCredit['alignment'] ?? 'split') === 'split')
                @include('storefront.partials.developer-credit', ['devCredit' => $devCredit, 'inlineMode' => true])
            @endif

            <div class="flex flex-wrap items-center justify-center gap-5">
                <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-white transition">Privacy</a>
                <a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-white transition">Terms</a>
                <a href="{{ route('admin.login') }}" data-no-transition class="hover:text-white transition">Admin Studio</a>
            </div>
        </div>
    </div>

    @if(!empty($devCredit['should_render']) && ($devCredit['alignment'] ?? 'split') !== 'split')
        @include('storefront.partials.developer-credit', ['devCredit' => $devCredit, 'inlineMode' => false])
    @endif
</footer>

{{-- Mobile Navigation Drawer --}}
<div x-cloak x-show="$store.commerce.mobileMenuOpen" class="fixed inset-0 z-50 flex lg:hidden no-print">
    <div @click="$store.commerce.mobileMenuOpen = false" class="fixed inset-0 bg-black/65 backdrop-blur-sm"></div>
    <div class="relative w-80 max-w-full bg-[#111913] text-[#F2F1EC] h-full p-6 flex flex-col justify-between overflow-y-auto z-10 border-r border-white/15">
        <div class="space-y-6">
            <div class="flex items-center justify-between gap-3 pb-4 border-b border-white/12">
                <a href="{{ route('home') }}" class="inline-flex items-center">
                    @if(!empty($headerLogoUrl))
                        <img src="{{ $headerLogoUrl }}" alt="{{ $siteSettings['store_name'] }}" class="h-9 w-auto max-w-[190px] object-contain">
                    @else
                        <span class="font-kinetic text-xl uppercase font-extrabold">{{ $siteSettings['store_name'] }}</span>
                    @endif
                </a>
                <button @click="$store.commerce.mobileMenuOpen = false" class="w-8 h-8 shrink-0 rounded-full bg-white/10 flex items-center justify-center cursor-pointer">✕</button>
            </div>
            <nav class="space-y-2">
                <a href="{{ route('home') }}" class="block py-2.5 border-b border-white/10 font-kinetic text-xl font-extrabold uppercase">01 // Home</a>
                <a href="{{ route('shop') }}" class="block py-2.5 border-b border-white/10 font-kinetic text-xl font-extrabold uppercase">02 // Shop All</a>
                @foreach($navCategories as $idx => $mCat)
                    <a href="{{ route('category.show', $mCat->slug) }}" class="block py-2.5 border-b border-white/10 font-kinetic text-xl font-extrabold uppercase">0{{ $idx + 3 }} // {{ $mCat->name }}</a>
                @endforeach
                <a href="{{ route('blog.index') }}" class="block py-2.5 border-b border-white/10 font-kinetic text-xl font-extrabold uppercase">Journal</a>
                <a href="{{ route('order.track') }}" class="block py-2.5 border-b border-white/10 font-kinetic text-xl font-extrabold uppercase">Track Order</a>
                <a href="{{ route('contact') }}" class="block py-2.5 font-kinetic text-xl font-extrabold uppercase">Contact</a>
            </nav>
        </div>
        <div class="pt-6 border-t border-white/12 space-y-2 font-tech text-xs uppercase tracking-wider">
            @auth
                <a href="{{ route('account.dashboard') }}" class="block py-3 px-4 rounded-full bg-[#F2F1EC] text-[#111813] text-center font-bold">My Account ↗</a>
            @else
                <a href="{{ route('login') }}" class="block py-3 px-4 rounded-full bg-[#F2F1EC] text-[#111813] text-center font-bold">Sign In / Register ↗</a>
            @endauth
        </div>
    </div>
</div>

{{-- Predictive Live Search Modal --}}
<div x-cloak x-show="$store.commerce.searchOpen" @keydown.escape.window="$store.commerce.searchOpen = false"
     class="fixed inset-0 z-50 bg-[#0D150F]/70 backdrop-blur-md flex items-start justify-center pt-16 sm:pt-24 px-4 no-print">
    <div @click.outside="$store.commerce.searchOpen = false" class="w-full max-w-2xl glass-panel-light rounded-3xl p-6 shadow-2xl text-[#111813] dark:text-white">
        <form action="{{ route('search') }}" method="GET" class="flex items-center gap-3 border-b border-[#D2D7CD] dark:border-[#263429] pb-4">
            <svg class="w-5 h-5 text-[#545E56]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            <input id="predictive-search-input"
                   name="q"
                   x-model="searchQuery"
                   @input.debounce.220ms="liveSearch()"
                   type="search"
                   placeholder="Search backpacks, cognac attachés, cabin trunks..."
                   class="flex-1 bg-transparent text-base sm:text-lg focus:outline-none">
            <button type="button" @click="$store.commerce.searchOpen = false" class="px-3 py-1 rounded-full bg-black/6 font-tech text-xs uppercase tracking-wider cursor-pointer">ESC</button>
        </form>

        <div class="mt-4 max-h-96 overflow-y-auto divide-y divide-[#E4EAE1] dark:divide-[#263429]">
            <template x-for="item in searchResults" :key="item.id">
                <a :href="item.url" class="py-3 px-2 rounded-xl flex items-center gap-4 hover:bg-black/5 dark:hover:bg-white/5 transition">
                    <img :src="item.image" :alt="item.name" class="w-14 h-16 rounded-lg object-cover bg-white border border-[#E4EAE1]">
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-sm truncate" x-text="item.name"></div>
                        <div class="font-tech text-xs text-[#545E56]" x-text="item.category || item.sku"></div>
                    </div>
                    <div class="text-sm font-bold" x-text="item.formatted_price"></div>
                </a>
            </template>
            <div x-show="searchQuery.length >= 2 && !searchBusy && searchResults.length === 0" class="py-8 text-center text-sm text-[#545E56]">
                No matching pieces found. Press Enter to view full search catalog.
            </div>
        </div>
    </div>
</div>

{{-- Slide-Out Shopping Bag Drawer --}}
<div x-cloak x-show="$store.commerce.cartOpen" @keydown.escape.window="$store.commerce.cartOpen = false" class="fixed inset-0 z-50 flex justify-end p-0 sm:p-3 no-print">
    <div @click="$store.commerce.cartOpen = false" x-transition.opacity class="fixed inset-0 bg-[#0D150F]/65 backdrop-blur-sm"></div>

    <div x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         class="relative w-full max-w-md bg-[#F8F8F4] sm:rounded-3xl h-full flex flex-col z-10 shadow-2xl overflow-hidden text-[#111813] border border-[#D2D7CD]">

        <div class="px-6 py-5 border-b border-[#D2D7CD] bg-white flex items-center justify-between">
            <div>
                <p class="font-tech text-[10px] uppercase tracking-[0.24em] text-[#7A5B28]">[ YOUR SELECTION ]</p>
                <h2 class="font-kinetic text-2xl font-extrabold uppercase tracking-tight">Carry Bag (<span x-text="$store.commerce.cart.count || 0"></span>)</h2>
            </div>
            <button @click="$store.commerce.cartOpen = false" class="w-9 h-9 rounded-full border border-[#D2D7CD] hover:bg-[#141F17] hover:text-white flex items-center justify-center text-xs transition cursor-pointer">✕</button>
        </div>

        <div x-show="$store.commerce.cart.free_shipping_threshold > 0" class="px-6 py-3 bg-[#E7E9E2] border-b border-[#D2D7CD] text-xs">
            <template x-if="$store.commerce.cart.free_shipping_remaining > 0">
                <div>Add <strong x-text="'{{ $siteSettings['currency_symbol'] ?? '₹' }}' + Math.ceil($store.commerce.cart.free_shipping_remaining).toLocaleString()"></strong> more for Complimentary Insured Shipping</div>
            </template>
            <template x-if="$store.commerce.cart.free_shipping_remaining <= 0">
                <div class="font-bold text-[#141F17]">✓ Unlocked Complimentary Express Insured Delivery</div>
            </template>
            <div class="mt-2 h-1.5 w-full rounded-full bg-black/10 overflow-hidden">
                <div class="h-full rounded-full bg-[#141F17] transition-all duration-300" :style="'width:' + ($store.commerce.cart.free_shipping_progress || 0) + '%'"></div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto px-6 divide-y divide-[#E4EAE1]">
            <template x-if="!$store.commerce.cart.items || $store.commerce.cart.items.length === 0">
                <div class="py-20 text-center space-y-4">
                    <div class="font-kinetic text-2xl font-extrabold uppercase">Your bag is empty</div>
                    <p class="text-sm text-[#545E56]">Explore handcrafted backpacks, briefcases, and cabin trunks.</p>
                    <a href="{{ route('shop') }}" @click="$store.commerce.cartOpen = false" class="btn-luxury-primary">Explore Collection ↗</a>
                </div>
            </template>

            <template x-for="item in $store.commerce.cart.items" :key="item.id">
                <div class="py-5 flex gap-4">
                    <a :href="item.url" class="w-20 h-24 shrink-0 rounded-xl bg-white border border-[#D2D7CD] overflow-hidden">
                        <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" class="font-bold text-sm hover:underline block truncate" x-text="item.name"></a>
                        <div x-show="item.variant_name" class="font-tech text-xs text-[#545E56] mt-0.5" x-text="item.variant_name"></div>
                        <div class="text-sm font-bold text-[#141F17] mt-1" x-text="item.formatted_unit_price"></div>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="inline-flex items-center rounded-full border border-[#D2D7CD] bg-white text-xs">
                                <button @click="$store.commerce.updateItem(item.id, item.quantity - 1)" class="px-2.5 py-1 hover:bg-black/5 rounded-l-full cursor-pointer">−</button>
                                <span class="px-3 py-1 font-tech font-bold" x-text="item.quantity"></span>
                                <button @click="$store.commerce.updateItem(item.id, item.quantity + 1)" class="px-2.5 py-1 hover:bg-black/5 rounded-r-full cursor-pointer">+</button>
                            </div>
                            <button @click="$store.commerce.removeItem(item.id)" class="font-tech text-[11px] uppercase text-[#545E56] hover:text-rose-600 underline cursor-pointer">Remove</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="$store.commerce.cart.items && $store.commerce.cart.items.length > 0" class="p-6 border-t border-[#D2D7CD] bg-white space-y-4">
            <div class="flex gap-2">
                <input x-model="couponInput" type="text" placeholder="PRIVILEGE CODE"
                       class="flex-1 rounded-full border border-[#D2D7CD] bg-[#F8F8F4] px-4 py-2 font-tech text-xs uppercase tracking-wider focus:outline-none">
                <button @click="$store.commerce.applyCoupon(couponInput); couponInput=''" class="px-5 py-2 rounded-full border border-[#141F17] text-[#141F17] font-tech text-xs uppercase tracking-wider font-bold hover:bg-[#141F17] hover:text-white transition cursor-pointer">Apply</button>
            </div>

            <div x-show="$store.commerce.cart.coupon_code" class="flex items-center justify-between text-xs text-[#141F17] bg-[#E7E9E2] rounded-xl px-3.5 py-2">
                <span>Code <strong x-text="$store.commerce.cart.coupon_code"></strong> (<span x-text="'-' + $store.commerce.cart.formatted_discount"></span>)</span>
                <button @click="$store.commerce.removeCoupon()" class="underline cursor-pointer">Remove</button>
            </div>

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between text-[#545E56]">
                    <span>Subtotal</span>
                    <span x-text="$store.commerce.cart.formatted_subtotal"></span>
                </div>
                <div class="flex justify-between font-bold text-base pt-2 border-t border-[#D2D7CD]">
                    <span>Estimated Total</span>
                    <span x-text="$store.commerce.cart.formatted_total"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('cart.index') }}" class="btn-luxury-outline text-center !px-3">View Bag</a>
                <a href="{{ route('checkout.index') }}" class="btn-luxury-primary text-center !px-3">Checkout ↗</a>
            </div>
        </div>
    </div>
</div>

{{-- Quick View Modal --}}
<div x-cloak x-show="$store.commerce.quickViewOpen" @keydown.escape.window="$store.commerce.quickViewOpen = false"
     class="fixed inset-0 z-50 bg-[#0D150F]/70 backdrop-blur-md flex items-center justify-center p-4 no-print">
    <div @click.outside="$store.commerce.quickViewOpen = false" class="w-full max-w-3xl bg-white rounded-3xl overflow-hidden shadow-2xl text-[#111813] border border-[#D2D7CD]">
        <template x-if="$store.commerce.quickViewLoading">
            <div class="p-14 text-center font-tech text-xs uppercase tracking-widest text-[#545E56]">LOADING PIECE SPECIFICATIONS...</div>
        </template>
        <template x-if="$store.commerce.quickViewProduct">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="aspect-[4/5] bg-gradient-to-b from-[#F5F4EF] to-[#E5E7DF] p-6 flex items-center justify-center relative overflow-hidden">
                    <img :src="$store.commerce.quickViewProduct.image" :alt="$store.commerce.quickViewProduct.name" class="w-[84%] h-[84%] object-contain cutout-card-shadow">
                </div>
                <div class="p-7 sm:p-8 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="px-3 py-1 rounded-full bg-[#E7E9E2] font-tech text-[10px] uppercase tracking-[0.2em] text-[#141F17] font-bold" x-text="$store.commerce.quickViewProduct.category"></span>
                            <button @click="$store.commerce.quickViewOpen = false" class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center text-xs cursor-pointer">✕</button>
                        </div>
                        <h3 class="font-kinetic text-2xl sm:text-3xl font-extrabold uppercase leading-tight" x-text="$store.commerce.quickViewProduct.name"></h3>
                        <div class="text-xl font-bold text-[#141F17]" x-text="$store.commerce.quickViewProduct.formatted_price"></div>
                        <p class="text-sm text-[#545E56] leading-relaxed" x-text="$store.commerce.quickViewProduct.short_description"></p>

                        <template x-if="$store.commerce.quickViewProduct.variants && $store.commerce.quickViewProduct.variants.length > 0">
                            <div class="pt-2 space-y-2">
                                <span class="block font-tech text-[10px] uppercase tracking-[0.2em] text-[#545E56]">Select Finish</span>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="v in $store.commerce.quickViewProduct.variants" :key="v.id">
                                        <button type="button"
                                                @click="$store.commerce.quickViewVariantId = v.id"
                                                :class="$store.commerce.quickViewVariantId === v.id ? 'bg-[#141F17] text-white border-[#141F17]' : 'bg-[#F8F8F4] text-[#111813] border-[#D2D7CD]'"
                                                class="px-3.5 py-1.5 rounded-full border font-tech text-[11px] font-bold transition cursor-pointer"
                                                x-text="v.name"></button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="space-y-3 pt-4 border-t border-[#E5E8E0]">
                        <button type="button"
                                @click="$store.commerce.addToCart($store.commerce.quickViewProduct.id, 1, $store.commerce.quickViewVariantId)"
                                class="btn-luxury-primary w-full">
                            Add to Carry Bag ↗
                        </button>
                        <a :href="$store.commerce.quickViewProduct.url" class="block text-center font-tech text-[11px] uppercase tracking-[0.2em] text-[#545E56] hover:text-[#111813]">
                            Full Specifications →
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

{{-- Toast Stack --}}
<div class="fixed bottom-5 right-5 z-50 space-y-2 pointer-events-none no-print">
    <template x-for="t in toasts" :key="t.id">
        <div x-transition
             class="pointer-events-auto px-5 py-3.5 rounded-full shadow-2xl font-tech text-xs uppercase tracking-[0.14em] flex items-center gap-3"
             :class="t.type === 'error' ? 'bg-rose-800 text-white' : 'bg-[#141F17] text-[#F2F1EC] border border-[#D8BE8B]/40'">
            <span class="w-2 h-2 rounded-full bg-[#D8BE8B]"></span>
            <span x-text="t.message"></span>
        </div>
    </template>
</div>

</body>
</html>
