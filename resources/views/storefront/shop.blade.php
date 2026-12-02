@extends('layouts.storefront')
@section('meta_title', ($metaTitle ?? $title).' — '.$siteSettings['store_name'])
@if(!empty($metaDescription)) @section('meta_description', $metaDescription) @endif
@section('full_bleed_hero', '1')

@section('content')
<div x-data="{ mobileFilters: false }">

    <!-- =====================================================================
         FULL-BLEED CINEMATIC COLLECTION HEADER (Under Floating Glass Navbar)
         ===================================================================== -->
    <div class="relative min-h-[420px] sm:min-h-[460px] flex flex-col justify-end overflow-hidden bg-[#0E1610] text-white">
        <img src="/demo-assets/hero-slide-2.jpg?v={{ @filemtime(public_path('demo-assets/hero-slide-2.jpg')) }}"
             alt="{{ $title }}"
             class="absolute inset-0 w-full h-full object-cover ken-burns-active">
        <div class="absolute inset-0"
             style="background:
                linear-gradient(96deg, rgba(10, 17, 12, 0.90) 0%, rgba(16, 26, 18, 0.72) 55%, rgba(16, 26, 18, 0.35) 100%),
                linear-gradient(180deg, rgba(10, 16, 12, 0.55) 0%, transparent 40%, rgba(10, 16, 12, 0.88) 100%);"></div>

        <div class="relative z-10 store-container pt-32 pb-10 sm:pb-12 space-y-6">
            <nav class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full glass-panel-dark text-[11px] uppercase tracking-[0.18em] text-[#D7E0D8] font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <span>/</span>
                @if(!empty($activeCategory))
                    @foreach($activeCategory->breadcrumbs() as $bc)
                        <a href="{{ route('category.show', $bc->slug) }}" class="hover:text-white transition">{{ $bc->name }}</a>
                        @if(!$loop->last)<span>/</span>@endif
                    @endforeach
                @else
                    <span class="text-[#E6D2A6] font-semibold">{{ $title }}</span>
                @endif
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <h1 class="font-editorial text-4xl sm:text-6xl font-semibold tracking-tight leading-none">{{ $title }}</h1>
                    @if(!empty($subtitle))
                        <p class="text-sm sm:text-base text-[#D4DED5] leading-relaxed">{{ $subtitle }}</p>
                    @else
                        <p class="text-sm sm:text-base text-[#D4DED5] leading-relaxed">Handcrafted small-batch leather goods, executive attachés, and cabin luggage engineered in Ahmedabad.</p>
                    @endif
                </div>

                <!-- Smoked Glass Sort & Filter Bar -->
                <div class="flex flex-wrap items-center gap-3 p-2 rounded-full glass-panel-dark">
                    <button @click="mobileFilters = !mobileFilters" class="lg:hidden px-4 py-2 rounded-full bg-white text-[#141D16] text-xs uppercase tracking-wider font-bold cursor-pointer">
                        Filters
                    </button>
                    <form method="GET" class="flex items-center gap-2 pl-3 pr-1">
                        @foreach(request()->except('sort', 'page') as $k => $v)
                            @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                        @endforeach
                        <label class="text-[11px] uppercase tracking-wider text-[#D4DED5] font-medium">Sort:</label>
                        <select name="sort" onchange="this.form.submit()" class="rounded-full bg-white/95 text-[#141D16] px-4 py-2 text-xs font-semibold focus:outline-none cursor-pointer">
                            @foreach(['featured' => 'Curated Featured', 'newest' => 'Newest Arrivals', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'best_selling' => 'Best Selling', 'rating' => 'Highest Rated'] as $sk => $sl)
                                <option value="{{ $sk }}" class="text-slate-900" @selected(request('sort', 'featured') === $sk)>{{ $sl }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <!-- Horizontal Department Quick-Slider Pills -->
            @if($categories->isNotEmpty())
                <div class="cinema-slider-track gap-2 pt-1">
                    <a href="{{ route('shop') }}"
                       class="cinema-slide-item px-4 py-2 rounded-full text-xs uppercase tracking-wider font-semibold transition {{ empty($activeCategory) && !request('category') ? 'bg-white text-[#141D16]' : 'glass-panel-dark text-white hover:bg-white/20' }}">
                        All Pieces
                    </a>
                    @foreach($categories as $cPill)
                        <a href="{{ route('category.show', $cPill->slug) }}"
                           class="cinema-slide-item px-4 py-2 rounded-full text-xs uppercase tracking-wider font-semibold transition {{ (!empty($activeCategory) && $activeCategory->id === $cPill->id) || request('category') === $cPill->slug ? 'bg-white text-[#141D16]' : 'glass-panel-dark text-white hover:bg-white/20' }}">
                            {{ $cPill->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- =====================================================================
         FROSTED GLASS FACET FILTERS + GALLERY GRID
         ===================================================================== -->
    <div class="store-container py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <!-- Frosted Glass Facet Filters Sidebar -->
            <aside :class="mobileFilters ? 'block' : 'hidden lg:block'" class="lg:col-span-3">
                <form method="GET" class="glass-panel-light rounded-3xl p-6 space-y-6 text-xs lg:sticky lg:top-28">
                    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

                    <div class="flex items-center justify-between pb-3 border-b border-[#D8DFD4]">
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#213224]">Refine Selection</span>
                        <a href="{{ url()->current() }}" class="text-[11px] theme-muted hover:underline">Reset</a>
                    </div>

                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2">Keyword</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..."
                               class="w-full rounded-xl border border-[#D8DFD4] bg-white/85 px-3.5 py-2.5 focus:outline-none focus:border-[#213224]">
                    </div>

                    @if(empty($activeCategory))
                        <div>
                            <label class="block font-bold uppercase tracking-widest mb-2.5">Department</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2.5 cursor-pointer"><input type="radio" name="category" value="" @checked(!request('category'))> All Departments</label>
                                @foreach($categories as $c)
                                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="radio" name="category" value="{{ $c->slug }}" @checked(request('category') === $c->slug)> {{ $c->name }}</label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($brands->isNotEmpty())
                        <div>
                            <label class="block font-bold uppercase tracking-widest mb-2">House / Brand</label>
                            <select name="brand" class="w-full rounded-xl border border-[#D8DFD4] bg-white/85 px-3 py-2.5">
                                <option value="">All Brands</option>
                                @foreach($brands as $b)
                                    <option value="{{ $b->slug }}" @selected(request('brand') === $b->slug)>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2">Price Range ({{ $siteSettings['currency_symbol'] ?? '₹' }})</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3 py-2">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="rounded-xl border border-[#D8DFD4] bg-white/85 px-3 py-2">
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-3 border-t border-[#D8DFD4]">
                        <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> Ready to Dispatch</label>
                        <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="on_sale" value="1" @checked(request()->boolean('on_sale'))> Privilege Pricing</label>
                    </div>

                    <button type="submit" class="btn-luxury-primary w-full !py-3 !text-xs">Apply Filters</button>
                </form>
            </aside>

            <!-- Product Catalog Grid -->
            <div class="lg:col-span-9 space-y-6">
                <div class="flex items-center justify-between px-1">
                    <div class="text-xs theme-muted">Showing <strong>{{ $products->total() }}</strong> handcrafted piece(s)</div>
                </div>

                @if($products->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            @include('storefront.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                    <div class="pt-6">{{ $products->links() }}</div>
                @else
                    <div class="p-16 glass-panel-light rounded-3xl text-center space-y-4">
                        <h2 class="font-editorial text-3xl">No matching pieces found</h2>
                        <p class="text-sm theme-muted">Adjust your filters or explore our complete collection.</p>
                        <a href="{{ route('shop') }}" class="btn-luxury-primary">View All Pieces</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
