@extends('layouts.storefront')
@section('meta_title', ($metaTitle ?? $title).' — '.$siteSettings['store_name'])
@if(!empty($metaDescription)) @section('meta_description', $metaDescription) @endif

@section('content')
<div x-data="{ mobileFilters: false }" class="store-container py-12 lg:py-16 space-y-10">
    <!-- Vibrant Editorial Header Banner -->
    <div class="relative overflow-hidden rounded-3xl p-8 sm:p-12 text-white shadow-2xl space-y-4"
         style="background: radial-gradient(circle at 88% 20%, rgba(251, 146, 60, 0.38), transparent 48%), linear-gradient(130deg, #141038 0%, #3730A3 52%, #9A3412 100%);">
        <nav class="flex items-center gap-2 text-xs uppercase tracking-widest text-indigo-200/80 font-semibold">
            <a href="{{ route('home') }}" class="hover:text-amber-300 transition">Home</a>
            <span>/</span>
            @if(!empty($activeCategory))
                @foreach($activeCategory->breadcrumbs() as $bc)
                    <a href="{{ route('category.show', $bc->slug) }}" class="hover:text-amber-300 transition">{{ $bc->name }}</a>
                    @if(!$loop->last)<span>/</span>@endif
                @endforeach
            @else
                <span class="text-amber-300">{{ $title }}</span>
            @endif
        </nav>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="space-y-2 max-w-2xl">
                <h1 class="font-editorial text-4xl sm:text-5xl font-bold tracking-tight">{{ $title }}</h1>
                @if(!empty($subtitle))
                    <p class="text-sm sm:text-base text-indigo-100/85 leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <button @click="mobileFilters = !mobileFilters" class="lg:hidden px-4 py-2 rounded-full bg-white/15 border border-white/25 text-xs uppercase tracking-wider font-bold cursor-pointer">
                    Filters
                </button>
                <form method="GET" class="flex items-center gap-2">
                    @foreach(request()->except('sort', 'page') as $k => $v)
                        @if(is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <label class="text-xs uppercase tracking-wider text-indigo-200/85 font-semibold">Sort:</label>
                    <select name="sort" onchange="this.form.submit()" class="rounded-full border border-white/25 bg-white/15 backdrop-blur-md text-white px-4 py-2 text-xs font-semibold focus:outline-none">
                        @foreach(['featured' => 'Curated Featured', 'newest' => 'Newest Arrivals', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'best_selling' => 'Best Selling', 'rating' => 'Highest Rated'] as $sk => $sl)
                            <option value="{{ $sk }}" class="text-slate-900" @selected(request('sort', 'featured') === $sk)>{{ $sl }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        @if(!empty($activeCategory) && $activeCategory->children->isNotEmpty())
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach($activeCategory->children as $sub)
                    <a href="{{ route('category.show', $sub->slug) }}" class="px-4 py-1.5 rounded-full text-xs uppercase tracking-wider font-bold bg-white/15 hover:bg-white hover:text-slate-950 transition">
                        {{ $sub->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Facet Filters Sidebar -->
        <aside :class="mobileFilters ? 'block' : 'hidden lg:block'" class="lg:col-span-3 space-y-6">
            <form method="GET" class="p-6 border theme-border theme-surface space-y-6 text-xs">
                @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                <div>
                    <label class="block font-bold uppercase tracking-widest mb-2">Keyword</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..." class="w-full border theme-border bg-transparent px-3 py-2">
                </div>

                @if(empty($activeCategory))
                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2">Department</label>
                        <div class="space-y-1.5">
                            <label class="flex items-center gap-2"><input type="radio" name="category" value="" @checked(!request('category'))> All Departments</label>
                            @foreach($categories as $c)
                                <label class="flex items-center gap-2"><input type="radio" name="category" value="{{ $c->slug }}" @checked(request('category') === $c->slug)> {{ $c->name }}</label>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($brands->isNotEmpty())
                    <div>
                        <label class="block font-bold uppercase tracking-widest mb-2">House / Brand</label>
                        <select name="brand" class="w-full border theme-border bg-transparent px-3 py-2">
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
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="border theme-border bg-transparent px-2.5 py-2">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="border theme-border bg-transparent px-2.5 py-2">
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t theme-border">
                    <label class="flex items-center gap-2"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> In Stock Only</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="on_sale" value="1" @checked(request()->boolean('on_sale'))> Privilege Sale</label>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="btn-luxury-primary flex-1 !py-2.5 !px-3 !text-[11px]">Apply</button>
                    <a href="{{ url()->current() }}" class="btn-luxury-outline !py-2.5 !px-3 !text-[11px]">Reset</a>
                </div>
            </form>
        </aside>

        <!-- Product Catalog Grid -->
        <div class="lg:col-span-9 space-y-8">
            <div class="text-xs theme-muted">Showing {{ $products->total() }} handcrafted piece(s)</div>

            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($products as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="pt-6">{{ $products->links() }}</div>
            @else
                <div class="p-16 border theme-border theme-surface text-center space-y-4">
                    <h2 class="font-editorial text-3xl">No matching pieces found</h2>
                    <p class="text-sm theme-muted">Adjust your filters or explore our complete collection.</p>
                    <a href="{{ route('shop') }}" class="btn-luxury-primary">View All Pieces</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
