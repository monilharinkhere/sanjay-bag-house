<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          storeDark: localStorage.getItem('store_dark') !== null
              ? localStorage.getItem('store_dark') === 'true'
              : '{{ $activeTheme['tokens']['appearance_mode'] ?? 'light' }}' === 'dark',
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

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
<body class="storefront-body min-h-screen flex flex-col"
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

<!-- Dynamic Vibrant Announcement Bar -->
@if($promoBar)
    <div style="background: linear-gradient(90deg, #1E1B4B 0%, #6D28D9 35%, #E11D48 70%, #EA580C 100%); color: #FFFFFF;"
         class="text-[11px] sm:text-xs tracking-[0.14em] uppercase py-2.5 px-4 text-center font-semibold shadow-sm">
        <span class="inline-block w-2 h-2 rounded-full bg-amber-300 animate-pulse mr-2 align-middle"></span>
        <span>{{ $promoBar->title }}</span>
        @if($promoBar->cta_url)
            <a href="{{ $promoBar->cta_url }}" class="inline-block ml-2.5 px-2.5 py-0.5 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-xs text-[10px] font-bold transition">{{ $promoBar->cta_text ?: 'Explore →' }}</a>
        @endif
    </div>
@elseif(!empty($siteSettings['announcement_enabled']) && !empty($siteSettings['announcement_text']))
    <div style="background: linear-gradient(90deg, #1E1B4B 0%, #6D28D9 35%, #E11D48 70%, #EA580C 100%);"
         class="text-white text-[11px] sm:text-xs tracking-[0.14em] uppercase py-2.5 px-4 text-center font-semibold shadow-sm">
        <a href="{{ $siteSettings['announcement_url'] ?: route('shop') }}" class="inline-flex items-center gap-2 hover:opacity-90 transition">
            <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span>
            <span>{{ $siteSettings['announcement_text'] }}</span>
            <span class="hidden sm:inline px-2 py-0.5 rounded-full bg-white/20 text-[10px] font-bold">Shop Edit →</span>
        </a>
    </div>
@endif

<!-- Luxury Prismatic Frosted Header -->
<header class="{{ ($activeTheme['tokens']['sticky_header'] ?? true) ? 'sticky top-0 z-40' : 'relative z-40' }} glass-header border-b theme-border">
    <div class="h-[2px] w-full bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-orange-500 opacity-85"></div>
    <div class="store-container h-20 flex items-center justify-between gap-6">
        <!-- Left: Mobile Menu + Desktop Navigation -->
        <div class="flex items-center gap-6">
            <button @click="$store.commerce.mobileMenuOpen = true" class="lg:hidden p-2 -ml-2" aria-label="Open Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 7h16M4 12h16M4 17h11"/></svg>
            </button>

            <nav class="hidden lg:flex items-center gap-7 text-xs uppercase tracking-[0.15em] font-bold">
                @if($headerMenu && $headerMenu->rootItems->isNotEmpty())
                    @foreach($headerMenu->rootItems as $item)
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative py-6">
                            <a href="{{ $item->url }}" @if($item->open_in_new_tab) target="_blank" @endif
                               class="nav-link-vibrant inline-flex items-center gap-1.5 hover:text-[var(--color-accent)] transition">
                                <span>{{ $item->label }}</span>
                                @if($item->badge_text)
                                    <span class="px-2 py-0.5 text-[9px] bg-gradient-to-r from-orange-500 to-rose-500 text-white rounded-full shadow-xs">{{ $item->badge_text }}</span>
                                @endif
                                @if($item->children->isNotEmpty() || $item->is_mega_menu)
                                    <svg class="w-3 h-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>

                            @if($item->is_mega_menu && $navCategories->isNotEmpty())
                                <div x-cloak x-show="open" x-transition.opacity.duration.150ms
                                     class="fixed left-0 right-0 top-full theme-surface border-b theme-border shadow-2xl py-10 z-50">
                                    <div class="store-container grid grid-cols-4 gap-8 normal-case tracking-normal">
                                        @foreach($navCategories->take(4) as $mCat)
                                            <div>
                                                <a href="{{ route('category.show', $mCat->slug) }}" class="font-editorial text-xl font-medium hover:text-[var(--color-accent)] block mb-3">
                                                    {{ $mCat->name }}
                                                </a>
                                                @if($mCat->imageUrl())
                                                    <a href="{{ route('category.show', $mCat->slug) }}" class="block editorial-image-wrap aspect-[16/10] mb-3">
                                                        <img src="{{ $mCat->imageUrl() }}" alt="{{ $mCat->name }}" class="w-full h-full object-cover zoom-on-hover" loading="lazy">
                                                    </a>
                                                @endif
                                                <ul class="space-y-1.5 text-sm theme-muted">
                                                    @foreach($mCat->children as $subCat)
                                                        <li><a href="{{ route('category.show', $subCat->slug) }}" class="hover:text-[var(--color-text)]">{{ $subCat->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif($item->children->isNotEmpty())
                                <div x-cloak x-show="open" x-transition.opacity.duration.150ms
                                     class="absolute left-0 top-full w-56 theme-surface border theme-border py-2 shadow-xl z-50 normal-case tracking-normal">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->url }}" class="block px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)]">{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <a href="{{ route('shop') }}" class="hover:text-[var(--color-accent)] transition">Shop</a>
                    @foreach($navCategories->take(3) as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="hover:text-[var(--color-accent)] transition">{{ $cat->name }}</a>
                    @endforeach
                    <a href="{{ route('blog.index') }}" class="hover:text-[var(--color-accent)] transition">Journal</a>
                    <a href="{{ route('page.show', 'about-us') }}" class="hover:text-[var(--color-accent)] transition">Maison</a>
                @endif
            </nav>
        </div>

        <!-- Center: Brand Wordmark / Logo -->
        <a href="{{ route('home') }}" class="text-center shrink-0 group">
            @if(!empty($siteSettings['logo_path']))
                <img src="{{ $siteSettings['logo_path'] }}" alt="{{ $siteSettings['store_name'] }}" class="h-9 sm:h-10 object-contain mx-auto">
            @else
                <span class="font-editorial text-2xl sm:text-3xl font-bold tracking-[0.06em] uppercase block leading-none text-gradient-royal group-hover:opacity-90 transition">
                    {{ $siteSettings['store_name'] }}
                </span>
                <span class="block text-[9px] uppercase tracking-[0.28em] text-[var(--color-accent)] font-bold mt-0.5">Atelier · Est. Ahmedabad</span>
            @endif
        </a>

        <!-- Right: Search, Appearance, Wishlist, Account, Cart -->
        <div class="flex items-center gap-1.5 sm:gap-3">
            <button @click="$store.commerce.searchOpen = true; $nextTick(() => $refs.searchModalInput?.focus())"
                    class="p-2 rounded-full hover:bg-[var(--color-surface-alt)] hover:text-[var(--color-accent)] transition cursor-pointer" aria-label="Search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            </button>

            <button @click="toggleStoreTheme()" class="hidden sm:inline-flex p-2 rounded-full hover:bg-[var(--color-surface-alt)] hover:text-[var(--color-accent)] transition cursor-pointer" title="Switch Appearance">
                <svg x-show="!storeDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg x-cloak x-show="storeDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>

            <a href="{{ route('wishlist.index') }}" class="relative p-2 rounded-full hover:bg-[var(--color-surface-alt)] hover:text-[var(--color-accent)] transition" aria-label="Wishlist">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <span x-cloak x-show="$store.commerce.wishlistCount > 0" x-text="$store.commerce.wishlistCount"
                      class="absolute top-0.5 right-0.5 min-w-4 h-4 px-1 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white text-[10px] font-bold flex items-center justify-center shadow-sm"></span>
            </a>

            @auth
                <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('account.dashboard') }}"
                   class="hidden sm:inline-flex p-2 rounded-full hover:bg-[var(--color-surface-alt)] hover:text-[var(--color-accent)] transition" title="Account">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex p-2 rounded-full hover:bg-[var(--color-surface-alt)] hover:text-[var(--color-accent)] transition" title="Sign In">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </a>
            @endauth

            <button @click="$store.commerce.cartOpen = true"
                    class="relative ml-1 px-3.5 py-2 rounded-full bg-gradient-to-r from-indigo-950 via-indigo-900 to-violet-900 text-white shadow-md shadow-indigo-950/20 flex items-center gap-2 hover:scale-105 transition-transform cursor-pointer"
                    aria-label="Shopping Bag">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="text-xs font-extrabold" x-text="$store.commerce.cart.count || 0">0</span>
            </button>
        </div>
    </div>
</header>

<!-- Flash Messages -->
@if(session('success') || session('error') || session('status'))
    <div class="store-container pt-4">
        @if(session('success') || session('status'))
            <div class="px-5 py-3.5 border theme-border theme-surface text-sm flex items-center justify-between">
                <span>{{ session('success') ?? session('status') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="px-5 py-3.5 border border-rose-400 bg-rose-50 text-rose-900 text-sm">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif

<!-- Main Page Content -->
<main class="flex-1">
    @yield('content')
</main>

<!-- Vibrant Aurora Luxury Footer -->
<footer class="relative overflow-hidden border-t border-white/10 text-[#F8F6FF] mt-20"
        style="background: linear-gradient(155deg, #0D0B1F 0%, #1C1642 52%, #2B1329 100%);">
    <div class="pointer-events-none absolute -top-28 -left-24 w-96 h-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-28 right-0 w-96 h-96 rounded-full bg-orange-500/20 blur-3xl"></div>
    <div class="h-1 w-full bg-gradient-to-r from-orange-500 via-rose-500 to-indigo-500"></div>
    <div class="relative z-10 store-container py-16 lg:py-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-4 space-y-4">
            <div class="font-editorial text-3xl tracking-[0.06em] uppercase text-gradient-vibrant font-bold">{{ $siteSettings['store_name'] }}</div>
            <p class="text-sm text-indigo-200/80 leading-relaxed max-w-sm">{{ $siteSettings['footer_about'] }}</p>
            <div class="text-xs text-indigo-200/70 space-y-1 pt-2">
                <div>{{ $siteSettings['business_address_line1'] }}, {{ $siteSettings['business_city'] }} {{ $siteSettings['business_postal_code'] }}</div>
                <div>{{ $siteSettings['support_phone'] }} · {{ $siteSettings['store_email'] }}</div>
                <div>{{ $siteSettings['store_hours'] }}</div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-3">
            <div class="text-xs uppercase tracking-[0.18em] text-amber-300 font-bold">{{ $footerCol1?->name ?? 'Collections' }}</div>
            <ul class="space-y-2 text-sm text-indigo-200/80">
                @if($footerCol1 && $footerCol1->rootItems->isNotEmpty())
                    @foreach($footerCol1->rootItems as $fi)
                        <li><a href="{{ $fi->url }}" class="hover:text-amber-300 transition">{{ $fi->label }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('shop') }}" class="hover:text-amber-300 transition">All Leather Goods</a></li>
                    @foreach($navCategories->take(4) as $fc)
                        <li><a href="{{ route('category.show', $fc->slug) }}" class="hover:text-amber-300 transition">{{ $fc->name }}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-3">
            <div class="text-xs uppercase tracking-[0.18em] text-amber-300 font-bold">{{ $footerCol2?->name ?? 'Client Concierge' }}</div>
            <ul class="space-y-2 text-sm text-indigo-200/80">
                <li><a href="{{ route('order.track') }}" class="hover:text-amber-300 transition">Track Your Order</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-amber-300 transition">Craftsmanship & FAQs</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-amber-300 transition">Contact & Boutique</a></li>
                <li><a href="{{ route('page.show', 'shipping-policy') }}" class="hover:text-amber-300 transition">Shipping & Delivery Policy</a></li>
                <li><a href="{{ route('page.show', 'return-and-refund-policy') }}" class="hover:text-amber-300 transition">Returns & Warranty</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3 space-y-4">
            <div class="text-xs uppercase tracking-[0.18em] text-amber-300 font-bold">Private Dispatches</div>
            <p class="text-sm text-indigo-200/80">Receive invitations to limited small-batch releases and private atelier previews.</p>
            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex items-center gap-2 bg-white/10 border border-white/15 rounded-full p-1.5 backdrop-blur-md">
                @csrf
                <input type="hidden" name="source" value="footer">
                <input type="email" name="email" required placeholder="Enter your email"
                       class="bg-transparent text-sm flex-1 px-3 py-1.5 focus:outline-none text-white placeholder-indigo-200/50">
                <button type="submit" class="px-4 py-2 rounded-full bg-gradient-to-r from-orange-500 to-rose-500 text-xs uppercase tracking-wider text-white font-bold shadow-md hover:brightness-110 transition cursor-pointer">Join →</button>
            </form>
            <div class="flex items-center gap-4 pt-2 text-xs uppercase tracking-widest text-indigo-200/75">
                @if(!empty($siteSettings['social_instagram']))<a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">Instagram</a>@endif
                @if(!empty($siteSettings['social_pinterest']))<a href="{{ $siteSettings['social_pinterest'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">Pinterest</a>@endif
                @if(!empty($siteSettings['social_youtube']))<a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener" class="hover:text-amber-300">YouTube</a>@endif
            </div>
        </div>
    </div>

    <div class="border-t border-[#262421]">
        <div class="store-container py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#78716C]">
            <div>{{ $siteSettings['footer_copyright'] }}</div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-white">Privacy Policy</a>
                <a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-white">Terms & Conditions</a>
                <a href="/sitemap.xml" class="hover:text-white">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile Navigation Drawer -->
<div x-cloak x-show="$store.commerce.mobileMenuOpen" class="fixed inset-0 z-50 flex lg:hidden">
    <div @click="$store.commerce.mobileMenuOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-xs"></div>
    <div class="relative w-80 max-w-full theme-surface h-full p-6 flex flex-col justify-between overflow-y-auto z-10">
        <div class="space-y-6">
            <div class="flex items-center justify-between pb-4 border-b theme-border">
                <span class="font-editorial text-2xl uppercase">{{ $siteSettings['store_name'] }}</span>
                <button @click="$store.commerce.mobileMenuOpen = false" class="p-1">✕</button>
            </div>
            <nav class="space-y-3 text-sm uppercase tracking-wider">
                <a href="{{ route('home') }}" class="block py-1.5">Home</a>
                <a href="{{ route('shop') }}" class="block py-1.5">Shop All</a>
                @foreach($navCategories as $mCat)
                    <a href="{{ route('category.show', $mCat->slug) }}" class="block py-1.5">{{ $mCat->name }}</a>
                @endforeach
                <a href="{{ route('blog.index') }}" class="block py-1.5">Journal</a>
                <a href="{{ route('order.track') }}" class="block py-1.5">Track Order</a>
                <a href="{{ route('contact') }}" class="block py-1.5">Contact</a>
            </nav>
        </div>
        <div class="pt-6 border-t theme-border space-y-2 text-xs uppercase tracking-wider">
            @auth
                <a href="{{ route('account.dashboard') }}" class="block py-2 font-semibold">My Account</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 font-semibold">Sign In / Register</a>
            @endauth
        </div>
    </div>
</div>

<!-- Predictive Instant Search Modal -->
<div x-cloak x-show="$store.commerce.searchOpen" @keydown.escape.window="$store.commerce.searchOpen = false"
     class="fixed inset-0 z-50 bg-black/65 backdrop-blur-xs flex items-start justify-center pt-16 px-4">
    <div @click.outside="$store.commerce.searchOpen = false" class="w-full max-w-2xl theme-surface border theme-border p-6 shadow-2xl">
        <form action="{{ route('search') }}" method="GET" class="flex items-center border-b theme-border pb-3 gap-3">
            <svg class="w-5 h-5 theme-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-5.2-5.2m1.7-4.3a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            <input x-ref="searchModalInput" x-model="searchQuery" @input.debounce.200ms="liveSearch()"
                   type="text" name="q" placeholder="Search handcrafted bags, cabin luggage, leather totes, SKU..."
                   class="w-full bg-transparent text-base focus:outline-none">
            <button type="button" @click="$store.commerce.searchOpen = false" class="text-xs uppercase tracking-wider theme-muted">Close</button>
        </form>

        <div class="mt-4 max-h-96 overflow-y-auto divide-y theme-border">
            <template x-for="item in searchResults" :key="item.id">
                <a :href="item.url" class="py-3 flex items-center gap-4 hover:opacity-80 transition">
                    <img :src="item.image" :alt="item.name" class="w-14 h-16 object-cover bg-[var(--color-surface-alt)]">
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-sm truncate" x-text="item.name"></div>
                        <div class="text-xs theme-muted" x-text="item.category || item.sku"></div>
                    </div>
                    <div class="text-sm font-semibold" x-text="item.formatted_price"></div>
                </a>
            </template>
            <div x-show="searchQuery.length >= 2 && !searchBusy && searchResults.length === 0" class="py-8 text-center text-sm theme-muted">
                No matching pieces found. Press Enter to view full search catalog.
            </div>
        </div>
    </div>
</div>

<!-- Slide-Out AJAX Shopping Cart Drawer -->
<div x-cloak x-show="$store.commerce.cartOpen" @keydown.escape.window="$store.commerce.cartOpen = false" class="fixed inset-0 z-50 flex justify-end">
    <div @click="$store.commerce.cartOpen = false" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-xs"></div>

    <div x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         class="relative w-full max-w-md theme-surface h-full flex flex-col z-10 shadow-2xl border-l theme-border">

        <div class="px-6 py-5 border-b theme-border flex items-center justify-between">
            <div>
                <h2 class="font-editorial text-2xl font-medium">Your Shopping Bag</h2>
                <p class="text-xs theme-muted"><span x-text="$store.commerce.cart.count || 0"></span> piece(s) selected</p>
            </div>
            <button @click="$store.commerce.cartOpen = false" class="p-2 text-sm uppercase tracking-widest theme-muted hover:text-[var(--color-text)] cursor-pointer">Close</button>
        </div>

        <!-- Complimentary Shipping Progress Bar -->
        <div x-show="$store.commerce.cart.free_shipping_threshold > 0" class="px-6 py-3 theme-surface-alt border-b theme-border text-xs">
            <template x-if="$store.commerce.cart.free_shipping_remaining > 0">
                <div>Add <strong x-text="'{{ $siteSettings['currency_symbol'] ?? '₹' }}' + Math.ceil($store.commerce.cart.free_shipping_remaining).toLocaleString()"></strong> more for Complimentary Insured Shipping</div>
            </template>
            <template x-if="$store.commerce.cart.free_shipping_remaining <= 0">
                <div class="font-semibold text-emerald-700">✓ Unlocked Complimentary Express Insured Delivery</div>
            </template>
            <div class="mt-2 h-1 w-full bg-black/10 overflow-hidden">
                <div class="h-full bg-[var(--color-accent)] transition-all duration-300" :style="'width:' + ($store.commerce.cart.free_shipping_progress || 0) + '%'"></div>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto px-6 divide-y theme-border">
            <template x-if="!$store.commerce.cart.items || $store.commerce.cart.items.length === 0">
                <div class="py-20 text-center space-y-4">
                    <div class="font-editorial text-2xl">Your bag is currently empty</div>
                    <p class="text-sm theme-muted">Explore handcrafted totes, briefcases, and travel luggage.</p>
                    <a href="{{ route('shop') }}" @click="$store.commerce.cartOpen = false" class="btn-luxury-primary">Explore Collection</a>
                </div>
            </template>

            <template x-for="item in $store.commerce.cart.items" :key="item.id">
                <div class="py-5 flex gap-4">
                    <a :href="item.url" class="w-20 h-24 shrink-0 bg-[var(--color-surface-alt)] overflow-hidden">
                        <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" class="font-medium text-sm hover:underline block truncate" x-text="item.name"></a>
                        <div x-show="item.variant_name" class="text-xs theme-muted mt-0.5" x-text="item.variant_name"></div>
                        <div class="text-sm font-semibold mt-1" x-text="item.formatted_unit_price"></div>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="inline-flex items-center border theme-border text-xs">
                                <button @click="$store.commerce.updateItem(item.id, item.quantity - 1)" class="px-2.5 py-1 hover:bg-[var(--color-surface-alt)] cursor-pointer">−</button>
                                <span class="px-3 py-1 font-medium" x-text="item.quantity"></span>
                                <button @click="$store.commerce.updateItem(item.id, item.quantity + 1)" class="px-2.5 py-1 hover:bg-[var(--color-surface-alt)] cursor-pointer">+</button>
                            </div>
                            <button @click="$store.commerce.removeItem(item.id)" class="text-xs theme-muted hover:text-rose-600 underline cursor-pointer">Remove</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Cart Drawer Footer + Coupon + Checkout -->
        <div x-show="$store.commerce.cart.items && $store.commerce.cart.items.length > 0" class="p-6 border-t theme-border space-y-4">
            <div class="flex gap-2">
                <input x-model="couponInput" type="text" placeholder="Privilege / Coupon code"
                       class="flex-1 border theme-border bg-transparent px-3 py-2 text-xs uppercase tracking-wider focus:outline-none">
                <button @click="$store.commerce.applyCoupon(couponInput); couponInput=''" class="px-4 py-2 border theme-border text-xs uppercase tracking-wider font-semibold hover:bg-[var(--color-primary)] hover:text-white transition cursor-pointer">Apply</button>
            </div>

            <div x-show="$store.commerce.cart.coupon_code" class="flex items-center justify-between text-xs text-emerald-700 bg-emerald-50 px-3 py-1.5">
                <span>Coupon <strong x-text="$store.commerce.cart.coupon_code"></strong> applied (<span x-text="'-' + $store.commerce.cart.formatted_discount"></span>)</span>
                <button @click="$store.commerce.removeCoupon()" class="underline cursor-pointer">Remove</button>
            </div>

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between theme-muted">
                    <span>Subtotal</span>
                    <span x-text="$store.commerce.cart.formatted_subtotal"></span>
                </div>
                <div class="flex justify-between font-semibold text-base pt-1 border-t theme-border">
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

<!-- Product Quick View Modal -->
<div x-cloak x-show="$store.commerce.quickViewOpen" @keydown.escape.window="$store.commerce.quickViewOpen = false"
     class="fixed inset-0 z-50 bg-black/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div @click.outside="$store.commerce.quickViewOpen = false" class="w-full max-w-3xl theme-surface border theme-border overflow-hidden shadow-2xl">
        <template x-if="$store.commerce.quickViewLoading">
            <div class="p-14 text-center text-sm theme-muted">Loading atelier preview...</div>
        </template>
        <template x-if="$store.commerce.quickViewProduct">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="aspect-[4/5] bg-[var(--color-surface-alt)]">
                    <img :src="$store.commerce.quickViewProduct.image" :alt="$store.commerce.quickViewProduct.name" class="w-full h-full object-cover">
                </div>
                <div class="p-7 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="flex justify-between items-start">
                            <span class="text-[11px] uppercase tracking-[0.2em] theme-accent font-semibold" x-text="$store.commerce.quickViewProduct.category"></span>
                            <button @click="$store.commerce.quickViewOpen = false" class="text-xs uppercase theme-muted cursor-pointer">✕</button>
                        </div>
                        <h3 class="font-editorial text-3xl font-medium" x-text="$store.commerce.quickViewProduct.name"></h3>
                        <div class="text-lg font-semibold" x-text="$store.commerce.quickViewProduct.formatted_price"></div>
                        <p class="text-sm theme-muted leading-relaxed" x-text="$store.commerce.quickViewProduct.short_description"></p>
                    </div>
                    <div class="space-y-3">
                        <button @click="$store.commerce.addToCart($store.commerce.quickViewProduct.id, 1, $store.commerce.quickViewProduct.default_variant_id); $store.commerce.quickViewOpen = false"
                                class="btn-luxury-primary w-full">
                            Add to Shopping Bag
                        </button>
                        <a :href="$store.commerce.quickViewProduct.url" class="block text-center text-xs uppercase tracking-[0.16em] theme-muted hover:underline">
                            View Full Specifications →
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

<!-- Storefront Toast Notifications -->
<div class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none">
    <template x-for="t in toasts" :key="t.id">
        <div class="pointer-events-auto px-5 py-3.5 bg-[#111110] text-white text-xs uppercase tracking-[0.14em] shadow-2xl border border-[#2E2A25]">
            <span x-text="t.message"></span>
        </div>
    </template>
</div>

@stack('scripts')
</body>
</html>
