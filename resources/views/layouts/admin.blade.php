<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{
    darkMode: localStorage.getItem('admin_dark') === 'true',
    sidebarCollapsed: localStorage.getItem('admin_sidebar_collapsed') === 'true',
    mobileNavOpen: false,
    cmdOpen: false,
    cmdQuery: '',
    cmdResults: { products: [], orders: [], customers: [], pages: [] },
    cmdLoading: false,
    notifOpen: false,
    quickOpen: false,
    confirmModal: { open: false, title: '', message: '', form: null },
    toasts: [],
    toggleDark() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('admin_dark', this.darkMode);
    },
    toggleSidebar() {
        this.sidebarCollapsed = !this.sidebarCollapsed;
        localStorage.setItem('admin_sidebar_collapsed', this.sidebarCollapsed);
    },
    async searchCommand() {
        if (this.cmdQuery.trim().length < 2) {
            this.cmdResults = { products: [], orders: [], customers: [], pages: [] };
            return;
        }
        this.cmdLoading = true;
        try {
            const r = await fetch('/admin/command-search?q=' + encodeURIComponent(this.cmdQuery), { headers: { Accept: 'application/json' } });
            if (r.ok) this.cmdResults = await r.json();
        } finally {
            this.cmdLoading = false;
        }
    }
}" :class="{ 'dark': darkMode }"
@keydown.window.prevent.cmd.k="cmdOpen = !cmdOpen; $nextTick(() => $refs.cmdInput?.focus())"
@keydown.window.prevent.ctrl.k="cmdOpen = !cmdOpen; $nextTick(() => $refs.cmdInput?.focus())"
@toast.window="toasts.push($event.detail); setTimeout(() => { toasts = toasts.filter(t => t.id !== $event.detail.id) }, 4200)">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Control Center') — {{ $siteSettings['store_name'] ?? 'Admin' }}</title>
    <link rel="icon" type="image/png" href="{{ $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased min-h-screen">
@php
    $adminUser = auth()->user();
    $pendingOrdersCount = \Illuminate\Support\Facades\Schema::hasTable('orders')
        ? \App\Models\Order::where('status', 'pending')->count() : 0;
    $lowStockCount = \Illuminate\Support\Facades\Schema::hasTable('products')
        ? \App\Models\Product::where('manage_stock', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count() : 0;
    $unreadNotifications = \Illuminate\Support\Facades\Schema::hasTable('system_notifications')
        ? \App\Models\SystemNotification::where('audience', 'admin')->whereNull('read_at')->latest('created_at')->take(8)->get()
        : collect();
    $unreadCount = \Illuminate\Support\Facades\Schema::hasTable('system_notifications')
        ? \App\Models\SystemNotification::where('audience', 'admin')->whereNull('read_at')->count() : 0;
@endphp

<div class="flex min-h-screen">
    <!-- Mobile Backdrop -->
    <div x-cloak x-show="mobileNavOpen" @click="mobileNavOpen = false"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs lg:hidden"></div>

    <!-- Collapsible Enterprise Sidebar -->
    <aside :class="[
            sidebarCollapsed ? 'lg:w-20' : 'lg:w-68',
            mobileNavOpen ? 'translate-x-0 w-68' : '-translate-x-full lg:translate-x-0'
        ]"
        class="fixed lg:sticky top-0 left-0 z-50 h-screen shrink-0 bg-slate-900 text-slate-200 border-r border-slate-800 flex flex-col transition-all duration-200">

        <!-- Brand Bar -->
        <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800/80">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <span x-show="sidebarCollapsed" class="w-9 h-9 rounded-lg bg-[#0E1510] border border-amber-500/35 p-1 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/brand/nsb6-mark.png') }}" alt="{{ $siteSettings['store_name'] ?? 'NSB6' }}" class="w-full h-full object-contain">
                </span>
                <div x-show="!sidebarCollapsed" class="flex items-center gap-2.5 truncate">
                    <img src="{{ $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png') }}"
                         alt="{{ $siteSettings['store_name'] ?? 'Commerce OS' }}"
                         class="h-9 w-auto max-w-[175px] object-contain shrink-0">
                </div>
            </a>
            <button @click="toggleSidebar()" class="hidden lg:inline-flex p-1.5 rounded-md text-slate-400 hover:text-white hover:bg-slate-800" title="Toggle sidebar">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"/></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-5 text-sm">
            <div>
                <div x-show="!sidebarCollapsed" class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Overview</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span x-show="!sidebarCollapsed" class="truncate">Business Dashboard</span>
                </a>
            </div>

            <div>
                <div x-show="!sidebarCollapsed" class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Commerce</div>
                <div class="space-y-1">
                    @adminCan('orders.view')
                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center justify-between gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.orders*') || request()->routeIs('admin.returns*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Orders & Returns</span>
                        </span>
                        @if($pendingOrdersCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full bg-amber-500/20 text-amber-300">{{ $pendingOrdersCount }}</span>
                        @endif
                    </a>
                    @endadminCan

                    @adminCan('products.view')
                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.products*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Products</span>
                    </a>
                    @endadminCan

                    @adminCan('categories.view')
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.categories*') || request()->routeIs('admin.collections*') || request()->routeIs('admin.brands*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Categories & Collections</span>
                    </a>
                    @endadminCan

                    @adminCan('inventory.view')
                    <a href="{{ route('admin.inventory.index') }}"
                       class="flex items-center justify-between gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.inventory*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 truncate">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Inventory</span>
                        </span>
                        @if($lowStockCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full bg-rose-500/20 text-rose-300">{{ $lowStockCount }}</span>
                        @endif
                    </a>
                    @endadminCan

                    @adminCan('customers.view')
                    <a href="{{ route('admin.customers.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.customers*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Customers</span>
                    </a>
                    @endadminCan

                    @adminCan('marketing.view')
                    <a href="{{ route('admin.marketing.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.marketing*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Marketing & Coupons</span>
                    </a>
                    @endadminCan
                </div>
            </div>

            <div>
                <div x-show="!sidebarCollapsed" class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Storefront Experience</div>
                <div class="space-y-1">
                    @adminCan('builder.view')
                    <a href="{{ route('admin.builder.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.builder*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm12 0a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Visual Website Builder</span>
                    </a>
                    @endadminCan

                    @adminCan('themes.view')
                    <a href="{{ route('admin.themes.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.themes*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Theme Studio</span>
                    </a>
                    @endadminCan

                    @adminCan('navigation.view')
                    <a href="{{ route('admin.navigation.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.navigation*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Navigation & Menus</span>
                    </a>
                    @endadminCan

                    @adminCan('cms.view')
                    <a href="{{ route('admin.cms.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cms*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">CMS, Blog & FAQs</span>
                    </a>
                    @endadminCan

                    @adminCan('media.view')
                    <a href="{{ route('admin.media.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.media*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Media Library</span>
                    </a>
                    @endadminCan

                    @adminCan('seo.view')
                    <a href="{{ route('admin.seo.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.seo*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">SEO & Redirects</span>
                    </a>
                    @endadminCan
                </div>
            </div>

            <div>
                <div x-show="!sidebarCollapsed" class="px-2.5 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Operations & System</div>
                <div class="space-y-1">
                    @adminCan('payments.view')
                    <a href="{{ route('admin.payments.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.payments*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Payments</span>
                    </a>
                    @endadminCan

                    @adminCan('shipping.view')
                    <a href="{{ route('admin.shipping.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.shipping*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Shipping & Zones</span>
                    </a>
                    @endadminCan

                    @adminCan('notifications.view')
                    <a href="{{ route('admin.notifications.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.notifications*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Notifications & Mail</span>
                    </a>
                    @endadminCan

                    @adminCan('settings.view')
                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Business Settings</span>
                    </a>
                    @endadminCan

                    @adminCan('roles.view')
                    <a href="{{ route('admin.roles.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.roles*') || request()->routeIs('admin.security*') || request()->routeIs('admin.activity-logs*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Roles, 2FA & Audit</span>
                    </a>
                    @endadminCan

                    @adminCan('backups.view')
                    <a href="{{ route('admin.maintenance.index') }}"
                       class="flex items-center gap-3 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.maintenance*') ? 'bg-amber-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Backups & System</span>
                    </a>
                    @endadminCan
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-slate-800 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-xs text-slate-400 hover:text-amber-400 truncate">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span x-show="!sidebarCollapsed">View Live Storefront</span>
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="p-1.5 rounded-md text-slate-400 hover:text-rose-400 hover:bg-slate-800" title="Sign Out">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar -->
        <header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-4 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="mobileNavOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Command Palette Trigger -->
                <button @click="cmdOpen = true; $nextTick(() => $refs.cmdInput?.focus())"
                        class="flex items-center gap-3 px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-sm hover:ring-1 hover:ring-amber-500/50 transition w-56 sm:w-80">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="truncate text-left flex-1">Search orders, products, pages...</span>
                    <kbd class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-semibold bg-white dark:bg-slate-700 rounded border border-slate-200 dark:border-slate-600">⌘K</kbd>
                </button>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Quick Action Menu -->
                <div class="relative" @click.outside="quickOpen = false">
                    <button @click="quickOpen = !quickOpen"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span class="hidden sm:inline">Quick Create</span>
                    </button>
                    <div x-cloak x-show="quickOpen" x-transition
                         class="absolute right-0 mt-2 w-52 rounded-xl bg-white dark:bg-slate-900 shadow-xl border border-slate-200 dark:border-slate-800 py-1.5 text-sm z-50">
                        <a href="{{ route('admin.products.create') }}" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-800">New Product</a>
                        <a href="{{ route('admin.orders.create') }}" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-800">Manual Order</a>
                        <a href="{{ route('admin.marketing.index') }}" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-800">New Coupon / Campaign</a>
                        <a href="{{ route('admin.cms.index') }}" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-800">New CMS Page / Post</a>
                        <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                        <a href="{{ route('admin.builder.index') }}" class="block px-4 py-2 text-amber-600 dark:text-amber-400 font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Open Visual Builder</a>
                    </div>
                </div>

                <!-- Dark/Light Mode -->
                <button @click="toggleDark()" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800" title="Toggle theme">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-cloak x-show="darkMode" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                <!-- Notification Bell -->
                <div class="relative" @click.outside="notifOpen = false">
                    <button @click="notifOpen = !notifOpen" class="relative p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900"></span>
                        @endif
                    </button>
                    <div x-cloak x-show="notifOpen" x-transition
                         class="absolute right-0 mt-2 w-80 sm:w-96 rounded-xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                            <span class="font-semibold text-sm">Notifications ({{ $unreadCount }})</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-amber-600 hover:underline">Mark all read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($unreadNotifications as $notif)
                                <a href="{{ $notif->action_url ?: route('admin.notifications.index') }}" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                    <div class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $notif->title }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-2">{{ $notif->message }}</div>
                                    <div class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at?->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">All caught up! No unread alerts.</div>
                            @endforelse
                        </div>
                        <a href="{{ route('admin.notifications.index') }}" class="block px-4 py-2.5 text-center text-xs font-medium bg-slate-50 dark:bg-slate-800/60 hover:text-amber-600">
                            Open Notification Center →
                        </a>
                    </div>
                </div>

                <!-- Admin Profile Pill -->
                <a href="{{ route('admin.security.2fa') }}" class="flex items-center gap-2.5 pl-2 border-l border-slate-200 dark:border-slate-800">
                    <span class="w-8 h-8 rounded-full bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold flex items-center justify-center">
                        {{ strtoupper(substr($adminUser?->name ?? 'A', 0, 1)) }}
                    </span>
                    <div class="hidden md:block text-left leading-tight">
                        <div class="text-xs font-semibold">{{ $adminUser?->name }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $adminUser?->roles->first()?->name ?? 'Administrator' }}</div>
                    </div>
                </a>
            </div>
        </header>

        <!-- Page Header & Breadcrumbs -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
            @hasSection('breadcrumbs')
                <nav class="text-xs text-slate-500 dark:text-slate-400 mb-2 flex items-center gap-1.5">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-600">Admin</a>
                    <span>/</span>
                    @yield('breadcrumbs')
                </nav>
            @endif

            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/40 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-300 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 rounded-xl border border-rose-200 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 px-4 py-3 text-sm text-rose-800 dark:text-rose-300">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 px-4 py-3 text-sm text-rose-800 dark:text-rose-300">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Command Palette Modal (Cmd/Ctrl + K) -->
<div x-cloak x-show="cmdOpen" @keydown.escape.window="cmdOpen = false"
     class="fixed inset-0 z-50 flex items-start justify-center pt-20 px-4 bg-slate-950/60 backdrop-blur-xs">
    <div @click.outside="cmdOpen = false"
         class="w-full max-w-xl rounded-2xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="flex items-center px-4 border-b border-slate-200 dark:border-slate-800">
            <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input x-ref="cmdInput" x-model="cmdQuery" @input.debounce.200ms="searchCommand()"
                   type="text" placeholder="Type to search orders, products, customers, or jump to module..."
                   class="w-full py-3.5 bg-transparent text-sm focus:outline-none">
            <button @click="cmdOpen = false" class="text-xs text-slate-400 px-2 py-1 rounded bg-slate-100 dark:bg-slate-800">ESC</button>
        </div>
        <div class="max-h-96 overflow-y-auto p-3 space-y-4 text-sm">
            <template x-if="cmdQuery.trim().length < 2">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">📊 Business Dashboard</a>
                    <a href="{{ route('admin.builder.index') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">🎨 Visual Website Builder</a>
                    <a href="{{ route('admin.themes.index') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">✨ Theme Studio</a>
                    <a href="{{ route('admin.products.create') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">➕ Create New Product</a>
                    <a href="{{ route('admin.orders.index') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">📦 Manage Orders</a>
                    <a href="{{ route('admin.settings.index') }}" class="p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2">⚙️ Business Settings</a>
                </div>
            </template>

            <template x-if="cmdResults.orders?.length">
                <div>
                    <div class="text-[11px] uppercase font-semibold text-slate-400 px-2 mb-1">Orders</div>
                    <template x-for="o in cmdResults.orders" :key="o.id">
                        <a :href="'/admin/orders/' + o.id" class="flex justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                            <span x-text="o.order_number + ' — ' + o.customer_name"></span>
                            <span class="text-xs text-amber-600" x-text="o.status"></span>
                        </a>
                    </template>
                </div>
            </template>

            <template x-if="cmdResults.products?.length">
                <div>
                    <div class="text-[11px] uppercase font-semibold text-slate-400 px-2 mb-1">Products</div>
                    <template x-for="p in cmdResults.products" :key="p.id">
                        <a :href="'/admin/products/' + p.id + '/edit'" class="flex justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                            <span x-text="p.name"></span>
                            <span class="text-xs text-slate-400" x-text="p.sku"></span>
                        </a>
                    </template>
                </div>
            </template>

            <template x-if="cmdResults.customers?.length">
                <div>
                    <div class="text-[11px] uppercase font-semibold text-slate-400 px-2 mb-1">Customers</div>
                    <template x-for="c in cmdResults.customers" :key="c.id">
                        <a :href="'/admin/customers/' + c.id" class="flex justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                            <span x-text="c.name"></span>
                            <span class="text-xs text-slate-400" x-text="c.email"></span>
                        </a>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

<!-- Toast Notifications -->
<div class="fixed bottom-5 right-5 z-50 space-y-2 pointer-events-none">
    <template x-for="t in toasts" :key="t.id">
        <div class="pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white bg-slate-900 dark:bg-amber-600">
            <span x-text="t.message"></span>
        </div>
    </template>
</div>

@stack('scripts')
</body>
</html>
