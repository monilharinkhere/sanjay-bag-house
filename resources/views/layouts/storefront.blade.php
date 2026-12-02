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
      :class="{ 'store-dark': storeDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = trim($__env->yieldContent('meta_title')) ?: ($siteSettings['seo_default_title'] ?? $siteSettings['store_name']);
        $pageDesc = trim($__env->yieldContent('meta_description')) ?: ($siteSettings['seo_default_description'] ?? $siteSettings['store_description']);
        $canonicalUrl = trim($__env->yieldContent('canonical_url')) ?: url()->current();
        $ogImage = trim($__env->yieldContent('og_image')) ?: ($siteSettings['seo_og_image'] ?: asset('images/placeholder-product.svg'));
        $isFullBleedHero = trim($__env->yieldContent('full_bleed_hero')) === '1';
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if(!empty($siteSettings['favicon_path']))
        <link rel="icon" href="{{ $siteSettings['favicon_path'] }}">
    @endif
    @if(!empty($siteSettings['google_search_console_verification']))
        <meta name="google-site-verification" content="{{ $siteSettings['google_search_console_verification'] }}">
    @endif

    <!-- Open Graph -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteSettings['store_name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Luxury Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
<body class="storefront-body min-h-screen flex flex-col selection:bg-[#213224] selection:text-[#F7F7F3]"
      x-data="{ toasts: [] }"
      @toast.window="toasts.push($event.detail); setTimeout(() => { toasts = toasts.filter(t => t.id !== $event.detail.id) }, 4000)">

@php
    $hasTables = \Illuminate\Support\Facades\Schema::hasTable('navigation_menus');
    $headerMenu = $hasTables ? \App\Models\NavigationMenu::with('rootItems.children')->where('location', 'header_primary')->first() : null;
    $footerCol1 = $hasTables ? \App\Models\NavigationMenu::with('rootItems')->where('location', 'footer_col_1')->first() : null;
    $footerCol2 = $hasTables ? \App\Models\NavigationMenu::with('rootItems')->where('location', 'footer_col_2')->first() : null;
    $footerCol3 = $hasTables ? \App\Models\NavigationMenu::with('rootItems')->where('location', 'footer_col_3')->first() : null;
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

<!-- =========================================================================
     FLOATING GLASSMORPHIC CAPSULE HEADER (Floats directly over Full-Image Hero)
     ========================================================================= -->
<div class="{{ $isFullBleedHero ? 'fixed top-0 inset-x-0 z-50' : 'sticky top-0 z-50 pt-3 pb-2' }} transition-all duration-500 pointer-events-none">

    @if($promoBar || (!empty($siteSettings['announcement_enabled']) && !empty($siteSettings['announcement_text'])))
        <div x-show="!scrolled"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 -translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-3"
             class="pointer-events-auto {{ $isFullBleedHero ? 'bg-[#0E1610]/65 backdrop-blur-md text-[#EAEFE9] border-b border-white/10' : 'mx-auto max-w-[1352px] mb-2 rounded-full bg-[#1C2A1F] text-[#F2F4F0] mx-4' }} text-[10px] sm:text-[11px] tracking-[0.18em] uppercase py-2 px-4 text-center font-medium">
            @if($promoBar)
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#D4BA86] mr-2 align-middle"></span>
                <span>{{ $promoBar->title }}</span>
                @if($promoBar->cta_url)
                    <a href="{{ $promoBar->cta_url }}" class="inline-block ml-2.5 px-2.5 py-0.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-[10px] font-semibold transition">{{ $promoBar->cta_text ?: 'Explore →' }}</a>
                @endif
            @else
                <a href="{{ $siteSettings['announcement_url'] ?: route('shop') }}" class="inline-flex items-center gap-2 hover:opacity-90 transition">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D4BA86]"></span>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                    <span class="hidden sm:inline px-2.5 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-semibold">Discover →</span>
                </a>
            @endif
        </div>
    @endif

    <div class="store-container {{ $isFullBleedHero ? 'pt-3 sm:pt-4' : '' }}">
        <header :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                    ? 'glass-dock-dark text-white'
                    : 'glass-dock-light text-[#141D16] dark:text-[#F2F4F0]'"
                class="pointer-events-auto rounded-2xl sm:rounded-full px-4 sm:px-7 h-16 sm:h-[72px] flex items-center justify-between gap-4 transition-all duration-500">

            <!-- Left: Mobile Menu + Brand Crest -->
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <button @click="$store.commerce.mobileMenuOpen = true"
                        class="lg:hidden p-2 -ml-1 rounded-full hover:bg-white/15 transition cursor-pointer"
                        aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 7h16M4 12h16M4 17h11"/></svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @if(!empty($siteSettings['logo_path']))
                        <img src="{{ $siteSettings['logo_path'] }}" alt="{{ $siteSettings['store_name'] }}" class="h-8 sm:h-9 object-contain">
                    @else
                        <span :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                                  ? 'bg-white/15 border-white/30 text-[#E5CFA0]'
                                  : 'bg-[#213224] border-[#213224] text-[#E5CFA0]'"
                              class="hidden sm:flex w-9 h-9 rounded-full border items-center justify-center font-editorial text-lg font-bold tracking-wider transition-colors duration-300">
                            S
                        </span>
                        <div class="leading-none">
                            <span class="font-editorial text-xl sm:text-2xl font-semibold tracking-[0.08em] uppercase block">
                                {{ $siteSettings['store_name'] }}
                            </span>
                            <span :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'text-[#D8C292]' : 'text-[#8C6D3F]'"
                                  class="block text-[8px] sm:text-[9px] uppercase tracking-[0.28em] font-semibold mt-0.5">
                                Leather &amp; Luggage Maison
                            </span>
                        </div>
                    @endif
                </a>
            </div>

            <!-- Center: Glass Pill Navigation -->
            <nav class="hidden lg:flex items-center gap-6 xl:gap-7 text-[11px] uppercase tracking-[0.16em] font-semibold">
                @if($headerMenu && $headerMenu->rootItems->isNotEmpty())
                    @foreach($headerMenu->rootItems as $item)
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative py-5">
                            <a href="{{ $item->url }}" @if($item->open_in_new_tab) target="_blank" @endif
                               class="nav-link-vibrant inline-flex items-center gap-1.5 opacity-90 hover:opacity-100 transition">
                                <span>{{ $item->label }}</span>
                                @if($item->badge_text)
                                    <span :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                                              ? 'bg-white/20 text-white border-white/25'
                                              : 'bg-[#EEF2EC] text-[#213224] border-[#CFD8CC]'"
                                          class="px-2 py-0.5 text-[9px] border rounded-full font-bold">{{ $item->badge_text }}</span>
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
                                     class="fixed left-4 right-4 max-w-[1340px] mx-auto top-24 glass-panel-light rounded-3xl p-8 text-[#141D16] z-50">
                                    <div class="grid grid-cols-4 gap-6 normal-case tracking-normal">
                                        @foreach($navCategories->take(4) as $mCat)
                                            <a href="{{ route('category.show', $mCat->slug) }}" class="group block p-3 rounded-2xl hover:bg-[#EEF2EC]/80 transition">
                                                @if($mCat->imageUrl())
                                                    <div class="aspect-[4/4] rounded-xl overflow-hidden bg-white mb-3 border border-[#E2E8DF]">
                                                        <img src="{{ $mCat->imageUrl() }}" alt="{{ $mCat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                                    </div>
                                                @endif
                                                <div class="font-editorial text-xl font-semibold text-[#141D16] group-hover:text-[#213224]">{{ $mCat->name }}</div>
                                                <div class="text-xs text-[#556157] mt-0.5">Explore Department →</div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif($item->children->isNotEmpty())
                                <div x-cloak x-show="open" x-transition.opacity.duration.150ms
                                     class="absolute left-0 top-full w-56 glass-panel-light rounded-2xl py-2.5 text-[#141D16] z-50 normal-case tracking-normal">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->url }}" class="block px-4 py-2 text-sm hover:bg-[#EEF2EC]/80 transition">{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <a href="{{ route('shop') }}" class="nav-link-vibrant opacity-90 hover:opacity-100 transition">Shop All</a>
                    @foreach($navCategories->take(3) as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="nav-link-vibrant opacity-90 hover:opacity-100 transition">{{ $cat->name }}</a>
                    @endforeach
                    <a href="{{ route('blog.index') }}" class="nav-link-vibrant opacity-90 hover:opacity-100 transition">Journal</a>
                    <a href="{{ route('page.show', 'about-us') }}" class="nav-link-vibrant opacity-90 hover:opacity-100 transition">Maison</a>
                @endif
            </nav>

            <!-- Right: Glass Action Cluster -->
            <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                <button @click="$store.commerce.searchOpen = true; $nextTick(() => $refs.searchModalInput?.focus())"
                        :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'hover:bg-white/15' : 'hover:bg-black/5'"
                        class="p-2.5 rounded-full transition cursor-pointer" aria-label="Search">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                </button>

                <button @click="toggleStoreTheme()"
                        :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'hover:bg-white/15' : 'hover:bg-black/5'"
                        class="hidden sm:inline-flex p-2.5 rounded-full transition cursor-pointer" title="Switch Appearance">
                    <svg x-show="!storeDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-cloak x-show="storeDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                <a href="{{ route('wishlist.index') }}"
                   :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'hover:bg-white/15' : 'hover:bg-black/5'"
                   class="relative p-2.5 rounded-full transition" aria-label="Wishlist">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span x-cloak x-show="$store.commerce.wishlistCount > 0" x-text="$store.commerce.wishlistCount"
                          class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-[#C8A96E] text-[#141D16] text-[10px] font-bold flex items-center justify-center"></span>
                </a>

                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('account.dashboard') }}"
                       :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'hover:bg-white/15' : 'hover:bg-black/5'"
                       class="hidden sm:inline-flex p-2.5 rounded-full transition" title="Account">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled) ? 'hover:bg-white/15' : 'hover:bg-black/5'"
                       class="hidden sm:inline-flex p-2.5 rounded-full transition" title="Sign In">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @endauth

                <button @click="$store.commerce.cartOpen = true"
                        :class="({{ $isFullBleedHero ? 'true' : 'false' }} && !scrolled)
                            ? 'bg-white/92 text-[#141D16] hover:bg-white'
                            : 'bg-[#213224] text-[#F7F7F3] hover:bg-[#2C4230]'"
                        class="relative ml-1 pl-3.5 pr-4 py-2 rounded-full shadow-md flex items-center gap-2 transition-all duration-300 cursor-pointer"
                        aria-label="Shopping Bag">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span class="hidden sm:inline text-[11px] uppercase tracking-wider font-semibold">Bag</span>
                    <span class="min-w-5 h-5 px-1.5 rounded-full bg-[#C8A96E] text-[#141D16] text-[11px] font-bold flex items-center justify-center" x-text="$store.commerce.cart.count || 0">0</span>
                </button>
            </div>
        </header>
    </div>
</div>

<!-- Flash Messages -->
@if(session('success') || session('status') || session('error'))
    <div class="store-container {{ $isFullBleedHero ? 'pt-28' : 'pt-4' }}">
        @if(session('success') || session('status'))
            <div class="px-5 py-3.5 glass-panel-light rounded-2xl text-sm flex items-center justify-between">
                <span>{{ session('success') ?? session('status') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="px-5 py-3.5 rounded-2xl border border-rose-300 bg-rose-50/90 backdrop-blur-md text-rose-900 text-sm">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif

<!-- Main Page Content -->
<main class="flex-1">
    @yield('content')
</main>

<!-- =========================================================================
     CINEMATIC ARCHITECTURAL DARK OLIVE & GLASS FOOTER
     ========================================================================= -->
<footer class="relative overflow-hidden border-t border-white/10 text-[#F2F4F0] mt-24"
        style="background: radial-gradient(circle at 85% 15%, rgba(67, 94, 72, 0.25) 0%, transparent 45%), linear-gradient(165deg, #0F1711 0%, #18251B 55%, #111A13 100%);">

    <!-- Top Glass Concierge Callout Ribbon -->
    <div class="store-container pt-14">
        <div class="glass-panel-dark rounded-3xl p-7 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-xl">
                <span class="text-[10px] uppercase tracking-[0.24em] text-[#D8BE8B] font-semibold">Private Atelier Concierge</span>
                <h3 class="font-editorial text-2xl sm:text-4xl font-semibold text-white">Bespoke Corporate Gifting &amp; Blind Monogramming</h3>
                <p class="text-xs sm:text-sm text-[#BCC8BD]">Hand-crafted in small numbered batches in Ahmedabad with insured pan-India express dispatch.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('shop') }}" class="px-6 py-3 rounded-full bg-[#F5F6F2] text-[#141D16] text-xs uppercase tracking-[0.14em] font-bold hover:bg-white transition">Explore Catalog →</a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-full border border-white/25 bg-white/8 text-white text-xs uppercase tracking-[0.14em] font-semibold hover:bg-white/15 transition">Visit Flagship</a>
            </div>
        </div>
    </div>

    <div class="relative z-10 store-container py-14 lg:py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-4 space-y-4">
            <div class="font-editorial text-3xl tracking-[0.06em] uppercase text-[#F7F7F3] font-semibold">{{ $siteSettings['store_name'] }}</div>
            <p class="text-sm text-[#B5C1B6] leading-relaxed max-w-sm">{{ $siteSettings['footer_about'] }}</p>
            <div class="text-xs text-[#93A295] space-y-1.5 pt-2">
                <div>{{ $siteSettings['business_address_line1'] }}, {{ $siteSettings['business_city'] }} {{ $siteSettings['business_postal_code'] }}</div>
                <div>{{ $siteSettings['support_phone'] }} · {{ $siteSettings['store_email'] }}</div>
                <div>{{ $siteSettings['store_hours'] }}</div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-3">
            <div class="text-xs uppercase tracking-[0.18em] text-[#D8BE8B] font-bold">{{ $footerCol1?->name ?? 'Collections' }}</div>
            <ul class="space-y-2.5 text-sm text-[#C4CEC5]">
                @if($footerCol1 && $footerCol1->rootItems->isNotEmpty())
                    @foreach($footerCol1->rootItems as $fi)
                        <li><a href="{{ $fi->url }}" class="hover:text-white transition">{{ $fi->label }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('shop') }}" class="hover:text-white transition">All Leather Goods</a></li>
                    @foreach($navCategories->take(4) as $fc)
                        <li><a href="{{ route('category.show', $fc->slug) }}" class="hover:text-white transition">{{ $fc->name }}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-3">
            <div class="text-xs uppercase tracking-[0.18em] text-[#D8BE8B] font-bold">{{ $footerCol2?->name ?? 'Client Concierge' }}</div>
            <ul class="space-y-2.5 text-sm text-[#C4CEC5]">
                <li><a href="{{ route('order.track') }}" class="hover:text-white transition">Track Your Order</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-white transition">Craftsmanship &amp; FAQs</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact &amp; Boutique</a></li>
                <li><a href="{{ route('page.show', 'shipping-policy') }}" class="hover:text-white transition">Shipping &amp; Delivery Policy</a></li>
                <li><a href="{{ route('page.show', 'return-and-refund-policy') }}" class="hover:text-white transition">Returns &amp; Warranty</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-4">
            <div class="text-xs uppercase tracking-[0.18em] text-[#D8BE8B] font-bold">Atelier Dispatches</div>
            <p class="text-sm text-[#B5C1B6]">Receive private invitations to numbered releases and seasonal trunk shows.</p>
            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex items-center gap-2 bg-white/8 backdrop-blur-md border border-white/18 rounded-full p-1.5">
                @csrf
                <input type="hidden" name="source" value="footer">
                <input type="email" name="email" required placeholder="Enter your email"
                       class="bg-transparent text-sm flex-1 px-3.5 py-1.5 focus:outline-none text-white placeholder-[#94A396]">
                <button type="submit" class="px-4 py-2 rounded-full bg-[#F5F6F2] text-[#141D16] text-xs uppercase tracking-wider font-bold hover:bg-white transition cursor-pointer">Join →</button>
            </form>
            <div class="flex items-center gap-4 pt-2 text-xs uppercase tracking-widest text-[#B5C1B6]">
                @if(!empty($siteSettings['social_instagram']))<a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" class="hover:text-white">Instagram</a>@endif
                @if(!empty($siteSettings['social_pinterest']))<a href="{{ $siteSettings['social_pinterest'] }}" target="_blank" rel="noopener" class="hover:text-white">Pinterest</a>@endif
                @if(!empty($siteSettings['social_youtube']))<a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener" class="hover:text-white">YouTube</a>@endif
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="store-container py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#88968A]">
            <div>{{ $siteSettings['footer_copyright'] }}</div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a>
                <a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-white transition">Terms &amp; Conditions</a>
                <a href="/sitemap.xml" class="hover:text-white transition">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<!-- Frosted Glass Mobile Navigation Drawer -->
<div x-cloak x-show="$store.commerce.mobileMenuOpen" class="fixed inset-0 z-50 flex lg:hidden">
    <div @click="$store.commerce.mobileMenuOpen = false" class="fixed inset-0 bg-black/55 backdrop-blur-sm"></div>
    <div class="relative w-80 max-w-full glass-panel-light h-full p-6 flex flex-col justify-between overflow-y-auto z-10 text-[#141D16]">
        <div class="space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#D8DFD4]">
                <span class="font-editorial text-2xl uppercase font-semibold">{{ $siteSettings['store_name'] }}</span>
                <button @click="$store.commerce.mobileMenuOpen = false" class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center">✕</button>
            </div>
            <nav class="space-y-2.5 text-sm uppercase tracking-wider font-medium">
                <a href="{{ route('home') }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">Home</a>
                <a href="{{ route('shop') }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">Shop All</a>
                @foreach($navCategories as $mCat)
                    <a href="{{ route('category.show', $mCat->slug) }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">{{ $mCat->name }}</a>
                @endforeach
                <a href="{{ route('blog.index') }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">Journal</a>
                <a href="{{ route('order.track') }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">Track Order</a>
                <a href="{{ route('contact') }}" class="block py-2 px-3 rounded-xl hover:bg-[#EEF2EC]">Contact</a>
            </nav>
        </div>
        <div class="pt-6 border-t border-[#D8DFD4] space-y-2 text-xs uppercase tracking-wider">
            @auth
                <a href="{{ route('account.dashboard') }}" class="block py-2.5 px-3 rounded-xl bg-[#213224] text-white text-center font-semibold">My Account</a>
            @else
                <a href="{{ route('login') }}" class="block py-2.5 px-3 rounded-xl bg-[#213224] text-white text-center font-semibold">Sign In / Register</a>
            @endauth
        </div>
    </div>
</div>

<!-- Frosted Glass Spotlight Search Modal -->
<div x-cloak x-show="$store.commerce.searchOpen" @keydown.escape.window="$store.commerce.searchOpen = false"
     class="fixed inset-0 z-50 bg-[#0D150F]/65 backdrop-blur-md flex items-start justify-center pt-20 px-4">
    <div @click.outside="$store.commerce.searchOpen = false" class="w-full max-w-2xl glass-panel-light rounded-3xl p-6 sm:p-7 shadow-2xl text-[#141D16]">
        <form action="{{ route('search') }}" method="GET" class="flex items-center border-b border-[#D8DFD4] pb-3.5 gap-3">
            <svg class="w-5 h-5 text-[#556157]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            <input x-ref="searchModalInput" x-model="searchQuery" @input.debounce.200ms="liveSearch()"
                   type="text" name="q" placeholder="Search handcrafted bags, cabin trunks, briefcases, SKU..."
                   class="w-full bg-transparent text-base focus:outline-none">
            <button type="button" @click="$store.commerce.searchOpen = false" class="px-3 py-1 rounded-full bg-black/5 text-xs uppercase tracking-wider text-[#556157] cursor-pointer">Esc</button>
        </form>

        <div class="mt-4 max-h-96 overflow-y-auto divide-y divide-[#E4EAE1]">
            <template x-for="item in searchResults" :key="item.id">
                <a :href="item.url" class="py-3 px-2 rounded-xl flex items-center gap-4 hover:bg-white/70 transition">
                    <img :src="item.image" :alt="item.name" class="w-14 h-16 rounded-lg object-cover bg-white border border-[#E4EAE1]">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm truncate" x-text="item.name"></div>
                        <div class="text-xs text-[#556157]" x-text="item.category || item.sku"></div>
                    </div>
                    <div class="text-sm font-bold text-[#213224]" x-text="item.formatted_price"></div>
                </a>
            </template>
            <div x-show="searchQuery.length >= 2 && !searchBusy && searchResults.length === 0" class="py-8 text-center text-sm text-[#556157]">
                No matching pieces found. Press Enter to view full search catalog.
            </div>
        </div>
    </div>
</div>

<!-- Frosted Glass Slide-Out Shopping Bag Drawer -->
<div x-cloak x-show="$store.commerce.cartOpen" @keydown.escape.window="$store.commerce.cartOpen = false" class="fixed inset-0 z-50 flex justify-end p-0 sm:p-3">
    <div @click="$store.commerce.cartOpen = false" x-transition.opacity class="fixed inset-0 bg-[#0D150F]/60 backdrop-blur-sm"></div>

    <div x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         class="relative w-full max-w-md glass-panel-light sm:rounded-3xl h-full flex flex-col z-10 shadow-2xl overflow-hidden text-[#141D16]">

        <div class="px-6 py-5 border-b border-[#D8DFD4] flex items-center justify-between">
            <div>
                <h2 class="font-editorial text-2xl font-semibold">Your Shopping Bag</h2>
                <p class="text-xs text-[#556157]"><span x-text="$store.commerce.cart.count || 0"></span> piece(s) selected</p>
            </div>
            <button @click="$store.commerce.cartOpen = false" class="w-9 h-9 rounded-full bg-black/5 hover:bg-black/10 flex items-center justify-center text-xs cursor-pointer">✕</button>
        </div>

        <!-- Complimentary Shipping Progress Bar -->
        <div x-show="$store.commerce.cart.free_shipping_threshold > 0" class="px-6 py-3.5 bg-[#EEF2EC]/80 border-b border-[#D8DFD4] text-xs">
            <template x-if="$store.commerce.cart.free_shipping_remaining > 0">
                <div>Add <strong x-text="'{{ $siteSettings['currency_symbol'] ?? '₹' }}' + Math.ceil($store.commerce.cart.free_shipping_remaining).toLocaleString()"></strong> more for Complimentary Insured Shipping</div>
            </template>
            <template x-if="$store.commerce.cart.free_shipping_remaining <= 0">
                <div class="font-semibold text-[#213224]">✓ Unlocked Complimentary Express Insured Delivery</div>
            </template>
            <div class="mt-2 h-1.5 w-full rounded-full bg-black/10 overflow-hidden">
                <div class="h-full rounded-full bg-[#213224] transition-all duration-300" :style="'width:' + ($store.commerce.cart.free_shipping_progress || 0) + '%'"></div>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto px-6 divide-y divide-[#E4EAE1]">
            <template x-if="!$store.commerce.cart.items || $store.commerce.cart.items.length === 0">
                <div class="py-20 text-center space-y-4">
                    <div class="font-editorial text-2xl">Your bag is currently empty</div>
                    <p class="text-sm text-[#556157]">Explore handcrafted totes, briefcases, and cabin trunks.</p>
                    <a href="{{ route('shop') }}" @click="$store.commerce.cartOpen = false" class="btn-luxury-primary">Explore Collection</a>
                </div>
            </template>

            <template x-for="item in $store.commerce.cart.items" :key="item.id">
                <div class="py-5 flex gap-4">
                    <a :href="item.url" class="w-20 h-24 shrink-0 rounded-xl bg-white border border-[#E4EAE1] overflow-hidden">
                        <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" class="font-semibold text-sm hover:underline block truncate" x-text="item.name"></a>
                        <div x-show="item.variant_name" class="text-xs text-[#556157] mt-0.5" x-text="item.variant_name"></div>
                        <div class="text-sm font-bold text-[#213224] mt-1" x-text="item.formatted_unit_price"></div>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="inline-flex items-center rounded-full border border-[#D8DFD4] bg-white/80 text-xs">
                                <button @click="$store.commerce.updateItem(item.id, item.quantity - 1)" class="px-2.5 py-1 hover:bg-black/5 rounded-l-full cursor-pointer">−</button>
                                <span class="px-3 py-1 font-semibold" x-text="item.quantity"></span>
                                <button @click="$store.commerce.updateItem(item.id, item.quantity + 1)" class="px-2.5 py-1 hover:bg-black/5 rounded-r-full cursor-pointer">+</button>
                            </div>
                            <button @click="$store.commerce.removeItem(item.id)" class="text-xs text-[#556157] hover:text-rose-600 underline cursor-pointer">Remove</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Cart Drawer Footer -->
        <div x-show="$store.commerce.cart.items && $store.commerce.cart.items.length > 0" class="p-6 border-t border-[#D8DFD4] bg-white/60 space-y-4">
            <div class="flex gap-2">
                <input x-model="couponInput" type="text" placeholder="Privilege / Coupon code"
                       class="flex-1 rounded-full border border-[#D8DFD4] bg-white/90 px-4 py-2 text-xs uppercase tracking-wider focus:outline-none">
                <button @click="$store.commerce.applyCoupon(couponInput); couponInput=''" class="px-5 py-2 rounded-full border border-[#213224] text-[#213224] text-xs uppercase tracking-wider font-semibold hover:bg-[#213224] hover:text-white transition cursor-pointer">Apply</button>
            </div>

            <div x-show="$store.commerce.cart.coupon_code" class="flex items-center justify-between text-xs text-[#213224] bg-[#EEF2EC] rounded-xl px-3.5 py-2">
                <span>Coupon <strong x-text="$store.commerce.cart.coupon_code"></strong> applied (<span x-text="'-' + $store.commerce.cart.formatted_discount"></span>)</span>
                <button @click="$store.commerce.removeCoupon()" class="underline cursor-pointer">Remove</button>
            </div>

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between text-[#556157]">
                    <span>Subtotal</span>
                    <span x-text="$store.commerce.cart.formatted_subtotal"></span>
                </div>
                <div class="flex justify-between font-bold text-base pt-2 border-t border-[#D8DFD4]">
                    <span>Estimated Total</span>
                    <span x-text="$store.commerce.cart.formatted_total"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('cart.index') }}" class="btn-luxury-outline text-center">View Bag</a>
                <a href="{{ route('checkout.index') }}" class="btn-luxury-primary text-center">Checkout</a>
            </div>
        </div>
    </div>
</div>

<!-- Frosted Glass Quick View Modal -->
<div x-cloak x-show="$store.commerce.quickViewOpen" @keydown.escape.window="$store.commerce.quickViewOpen = false"
     class="fixed inset-0 z-50 bg-[#0D150F]/65 backdrop-blur-md flex items-center justify-center p-4">
    <div @click.outside="$store.commerce.quickViewOpen = false" class="w-full max-w-3xl glass-panel-light rounded-3xl overflow-hidden shadow-2xl text-[#141D16]">
        <template x-if="$store.commerce.quickViewLoading">
            <div class="p-14 text-center text-sm text-[#556157]">Loading atelier preview...</div>
        </template>
        <template x-if="$store.commerce.quickViewProduct">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="aspect-[4/5] bg-white p-4">
                    <img :src="$store.commerce.quickViewProduct.image" :alt="$store.commerce.quickViewProduct.name" class="w-full h-full object-cover rounded-2xl">
                </div>
                <div class="p-7 sm:p-8 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="px-3 py-1 rounded-full bg-[#EEF2EC] text-[10px] uppercase tracking-[0.2em] text-[#213224] font-bold" x-text="$store.commerce.quickViewProduct.category"></span>
                            <button @click="$store.commerce.quickViewOpen = false" class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center text-xs cursor-pointer">✕</button>
                        </div>
                        <h3 class="font-editorial text-3xl font-semibold leading-tight" x-text="$store.commerce.quickViewProduct.name"></h3>
                        <div class="text-xl font-bold text-[#213224]" x-text="$store.commerce.quickViewProduct.formatted_price"></div>
                        <p class="text-sm text-[#556157] leading-relaxed" x-text="$store.commerce.quickViewProduct.short_description"></p>
                    </div>
                    <div class="space-y-3">
                        <button @click="$store.commerce.addToCart($store.commerce.quickViewProduct.id, 1, $store.commerce.quickViewProduct.default_variant_id); $store.commerce.quickViewOpen = false"
                                class="btn-luxury-primary w-full">
                            Add to Shopping Bag
                        </button>
                        <a :href="$store.commerce.quickViewProduct.url" class="block text-center text-xs uppercase tracking-[0.16em] text-[#556157] hover:text-[#141D16] hover:underline">
                            View Full Specifications →
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

<!-- Glass Toast Notifications -->
<div class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none">
    <template x-for="t in toasts" :key="t.id">
        <div class="pointer-events-auto px-5 py-3.5 rounded-2xl glass-dock-dark text-white text-xs uppercase tracking-[0.14em] shadow-2xl flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#D8BE8B]"></span>
            <span x-text="t.message"></span>
        </div>
    </template>
</div>

@stack('scripts')
</body>
</html>
