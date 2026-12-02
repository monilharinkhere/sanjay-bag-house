@extends('layouts.storefront')
@section('meta_title', ($metaTitle ?? $title).' — '.$siteSettings['store_name'])
@if(!empty($metaDescription)) @section('meta_description', $metaDescription) @endif
@section('full_bleed_hero', '1')

@section('content')
<div x-data="{ mobileFilters: false }">

    <!-- =====================================================================
         KINETIC TYPOGRAPHY AGENCY COLLECTION HEADER (Moving Text Behind Bag!)
         ===================================================================== -->
    @php
        $headerCutout = $activeCategory?->cutoutImageUrl();
        if (!$headerCutout || !str_contains($headerCutout, '/demo-assets/cutouts/')) {
            $headerCutout = '/demo-assets/cutouts/backpack-olive.png?v=' . (@filemtime(public_path('demo-assets/cutouts/backpack-olive.png')) ?: time());
        }
        $headerWord = strtoupper($title);
    @endphp
    <div data-parallax-stage class="relative min-h-[430px] sm:min-h-[470px] flex flex-col justify-between overflow-hidden bg-[#101812] text-[#F2F1EC] border-b border-white/15">
        <div class="absolute inset-0 pointer-events-none"
             style="background-image:
                radial-gradient(circle at 72% 48%, rgba(45, 72, 52, 0.45) 0%, rgba(15, 23, 17, 0.96) 68%),
                linear-gradient(to right, rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.04) 1px, transparent 1px);
                background-size: 100% 100%, 96px 96px, 96px 96px;"></div>

        <!-- Giant Moving Kinetic Text Behind Category Cutout Bag -->
        <div data-parallax-bg class="absolute inset-x-0 top-1/2 -translate-y-1/2 z-10 pointer-events-none select-none overflow-hidden opacity-45" aria-hidden="true">
            <div class="kinetic-marquee-left items-center">
                @for($m = 0; $m < 2; $m++)
                    <span class="kinetic-display text-[clamp(4.2rem,12vw,11.5rem)] kinetic-stroke-gold pr-8">
                        {{ $headerWord }} • CARRY ARCHIVE • SANJAY BAG HOUSE •
                    </span>
                @endfor
            </div>
        </div>

        <!-- Floating Category Cutout on Right (Desktop) -->
        <div class="hidden lg:flex absolute right-14 top-24 bottom-8 z-20 items-center justify-center pointer-events-none">
            <div data-parallax-fg>
                <img src="{{ $headerCutout }}" alt="{{ $title }}" class="max-h-[310px] w-auto object-contain cutout-levitate">
            </div>
        </div>

        <div class="relative z-30 store-container pt-32 pb-10 sm:pb-12 space-y-6 mt-auto">
            <nav class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full glass-panel-dark font-tech text-[10px] uppercase tracking-[0.22em] text-[#D8BE8B]">
                <a href="{{ route('home') }}" class="hover:text-white transition">HOME</a>
                <span>/</span>
                @if(!empty($activeCategory))
                    @foreach($activeCategory->breadcrumbs() as $bc)
                        <a href="{{ route('category.show', $bc->slug) }}" class="hover:text-white transition">{{ strtoupper($bc->name) }}</a>
                        @if(!$loop->last)<span>/</span>@endif
                    @endforeach
                @else
                    <span class="text-white font-bold">{{ $headerWord }}</span>
                @endif
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-2.5 max-w-2xl">
                    <h1 class="kinetic-display text-4xl sm:text-6xl lg:text-7xl leading-[0.92]">{{ $title }}</h1>
                    @if(!empty($subtitle))
                        <p class="text-sm sm:text-base text-white/75 leading-relaxed">{{ $subtitle }}</p>
                    @else
                        <p class="text-sm sm:text-base text-white/75 leading-relaxed">Handcrafted small-batch leather goods, executive attachés, and cabin luggage engineered in Ahmedabad.</p>
                    @endif
                </div>

                <!-- Sort & Filter Bar -->
                <div class="flex flex-wrap items-center gap-3 p-2 rounded-full glass-panel-dark">
                    <button @click="mobileFilters = !mobileFilters" class="lg:hidden px-4 py-2 rounded-full bg-[#F2F1EC] text-[#111813] font-tech text-xs uppercase tracking-wider font-bold cursor-pointer">
                        Filters
                    </button>
                    <form method="GET" class="flex items-center gap-2 pl-3 pr-1">
                        @foreach(request()->except('sort', 'page') as $k => $v)
                            @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                        @endforeach
                        <label class="font-tech text-[10px] uppercase tracking-wider text-white/70">SORT:</label>
                        <select name="sort" onchange="this.form.submit()" class="rounded-full bg-[#F2F1EC] text-[#111813] px-4 py-2 font-tech text-xs font-bold focus:outline-none cursor-pointer">
                            @foreach(['featured' => 'Curated Featured', 'newest' => 'Newest Arrivals', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'best_selling' => 'Best Selling', 'rating' => 'Highest Rated'] as $sk => $sl)
                                <option value="{{ $sk }}" class="text-slate-900" @selected(request('sort', 'featured') === $sk)>{{ $sl }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <!-- Horizontal Department Quick-Reel Pills -->
            @if($categories->isNotEmpty())
                <div data-horizontal-reel class="kinetic-reel gap-2 pt-1">
                    <a href="{{ route('shop') }}"
                       class="kinetic-reel-item px-4 py-2 rounded-full font-tech text-[11px] uppercase tracking-wider font-bold transition {{ empty($activeCategory) && !request('category') ? 'bg-[#F2F1EC] text-[#111813]' : 'glass-panel-dark text-white hover:bg-white/20' }}">
                        All Pieces
                    </a>
                    @foreach($categories as $cPill)
                        <a href="{{ route('category.show', $cPill->slug) }}"
                           class="kinetic-reel-item px-4 py-2 rounded-full font-tech text-[11px] uppercase tracking-wider font-bold transition {{ (!empty($activeCategory) && $activeCategory->id === $cPill->id) || request('category') === $cPill->slug ? 'bg-[#F2F1EC] text-[#111813]' : 'glass-panel-dark text-white hover:bg-white/20' }}">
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
