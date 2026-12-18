@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Product' : 'New Product')
@section('breadcrumbs')
    <a href="{{ route('admin.products.index') }}" class="hover:text-amber-600">Products</a>
    <span>/</span><span>{{ $product->exists ? $product->name : 'Create Product' }}</span>
@endsection

@section('content')
@php
    $existingSpecs = collect($product->specifications ?? [])->map(function ($v, $k) {
        if (is_array($v)) {
            return [
                'key' => (string) ($v['label'] ?? $v['key'] ?? $k),
                'val' => (string) ($v['value'] ?? $v['val'] ?? ''),
            ];
        }

        return ['key' => (string) $k, 'val' => (string) $v];
    })->values()->all();
    if (empty($existingSpecs)) {
        $existingSpecs = [['key' => 'Material', 'val' => 'Full-Grain Leather'], ['key' => 'Hardware', 'val' => 'Solid Brushed Brass']];
    }
    $existingVariants = $product->exists ? $product->variants->map(fn ($v) => [
        'id' => $v->id,
        'name' => $v->name,
        'sku' => $v->sku,
        'color' => $v->option_values['Color'] ?? '',
        'size' => $v->option_values['Size'] ?? '',
        'regular_price' => $v->regular_price,
        'sale_price' => $v->sale_price,
        'stock_quantity' => $v->stock_quantity,
    ])->values()->all() : [];
@endphp

<form x-data="{
        productType: '{{ old('product_type', $product->product_type ?: 'simple') }}',
        specs: @js($existingSpecs),
        variants: @js($existingVariants),
        genColors: 'Obsidian Black, Saddle Cognac',
        genSizes: 'Standard, Cabin 55cm',
        generateMatrix() {
            const colors = this.genColors.split(',').map(s => s.trim()).filter(Boolean);
            const sizes = this.genSizes.split(',').map(s => s.trim()).filter(Boolean);
            const baseSku = (document.querySelector('[name=sku]')?.value || 'SKU').toUpperCase();
            const basePrice = document.querySelector('[name=regular_price]')?.value || 4999;
            this.variants = [];
            let idx = 1;
            for (const c of (colors.length ? colors : [''])) {
                for (const s of (sizes.length ? sizes : [''])) {
                    const label = [c, s].filter(Boolean).join(' / ') || ('Variant ' + idx);
                    this.variants.push({
                        id: null,
                        name: label,
                        sku: baseSku + '-' + idx,
                        color: c,
                        size: s,
                        regular_price: basePrice,
                        sale_price: '',
                        stock_quantity: 10
                    });
                    idx++;
                }
            }
        }
      }"
      method="POST"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">{{ $product->exists ? 'Edit: '.$product->name : 'Create New Product' }}</h1>
            <p class="text-sm text-slate-500">Complete product specification, gallery, variants, inventory, merchandising, and SEO.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($product->exists)
                <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">View on Storefront ↗</a>
            @endif
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold cursor-pointer">
                {{ $product->exists ? 'Save Product Changes' : 'Publish Product' }}
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Main Column -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Core Details -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <h2 class="font-semibold text-base">Product Identity & Story</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold mb-1">Product Title</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Short Atelier Summary</label>
                    <textarea name="short_description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Primary Material</label>
                        <input type="text" name="material" value="{{ old('material', $product->material) }}" placeholder="e.g. Full-Grain Vegetable-Tanned Leather" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Dimensions Summary</label>
                        <input type="text" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" placeholder="e.g. 55 × 38 × 23 cm · 38L" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Detailed Craftsmanship Description (HTML / Rich Text)</label>
                    <textarea name="description" rows="6" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Pricing, Tax & Inventory -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-base">Pricing, GST HSN & Inventory</h2>
                    <select x-model="productType" name="product_type" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs font-semibold">
                        <option value="simple">Simple Product</option>
                        <option value="variable">Variable Product (Multi-Variant)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Master SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Barcode / EAN</label>
                        <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">HSN Code (GST)</label>
                        <input type="text" name="hsn_code" value="{{ old('hsn_code', $product->hsn_code ?: '4202') }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tax Class</label>
                        <select name="tax_class" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                            @foreach(['standard' => 'Standard Rate', 'reduced' => 'Reduced Rate', 'zero' => 'Zero Rated (0%)', 'exempt' => 'Tax Exempt'] as $tk => $tl)
                                <option value="{{ $tk }}" @selected(old('tax_class', $product->tax_class) === $tk)>{{ $tl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Regular Price</label>
                        <input type="number" step="0.01" name="regular_price" value="{{ old('regular_price', $product->regular_price ?? 0) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Sale Price (Optional)</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Cost Price (Margin Analytics)</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 10) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Low-Stock Alert</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Weight (grams)</label>
                        <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 900) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div class="flex flex-col justify-end gap-1 text-xs">
                        <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="manage_stock" value="1" @checked(old('manage_stock', $product->manage_stock ?? true))> Track Stock</label>
                        <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="allow_backorders" value="1" @checked(old('allow_backorders', $product->allow_backorders))> Allow Backorders</label>
                    </div>
                </div>
            </div>

            <!-- Variable Product Variant Matrix -->
            <div x-cloak x-show="productType === 'variable'" class="rounded-2xl bg-white dark:bg-slate-900 border border-amber-400/60 p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-base">Product Variants Matrix</h2>
                        <p class="text-xs text-slate-500">Generate combinations from Color & Size options or add custom SKUs.</p>
                    </div>
                    <button type="button" @click="variants.push({id:null, name:'', sku:'', color:'', size:'', regular_price:0, sale_price:'', stock_quantity:5})"
                            class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-semibold">+ Add Variant Row</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950">
                    <input type="text" x-model="genColors" placeholder="Colors (comma-separated)" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5 text-xs">
                    <input type="text" x-model="genSizes" placeholder="Sizes (comma-separated)" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5 text-xs">
                    <button type="button" @click="generateMatrix()" class="rounded-lg bg-amber-600 text-white text-xs font-semibold py-1.5 cursor-pointer">Generate Variant Matrix</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(v, idx) in variants" :key="idx">
                        <div class="grid grid-cols-2 sm:grid-cols-7 gap-2 items-center p-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-xs">
                            <input type="hidden" :name="`variants[${idx}][id]`" :value="v.id || ''">
                            <input type="text" :name="`variants[${idx}][name]`" x-model="v.name" placeholder="Variant Label" class="sm:col-span-2 rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                            <input type="text" :name="`variants[${idx}][sku]`" x-model="v.sku" placeholder="Variant SKU" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5 font-mono">
                            <input type="text" :name="`variants[${idx}][color]`" x-model="v.color" placeholder="Color" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                            <input type="text" :name="`variants[${idx}][size]`" x-model="v.size" placeholder="Size" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                            <input type="number" step="0.01" :name="`variants[${idx}][regular_price]`" x-model="v.regular_price" placeholder="Price" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                            <div class="flex items-center gap-1">
                                <input type="number" :name="`variants[${idx}][stock_quantity]`" x-model="v.stock_quantity" placeholder="Qty" class="w-16 rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                                <button type="button" @click="variants.splice(idx, 1)" class="text-rose-600 px-1">✕</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Images, Video, PDF Brochure & Specifications -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-5">
                <h2 class="font-semibold text-base">Media Gallery, Brochure PDF & Technical Specifications</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold">Primary Featured Image (Upload or URL)</label>
                        <input type="file" name="featured_image_file" accept="image/*" class="w-full text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-amber-600 file:text-white file:font-semibold">
                        <input type="text" name="featured_image" value="{{ old('featured_image', $product->featured_image) }}" placeholder="/storage/..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold">Product Video (Upload MP4/WebM or URL)</label>
                        <input type="file" name="video_file" accept="video/mp4,video/webm" class="w-full text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white file:font-semibold">
                        <input type="text" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="/storage/... or YouTube/Vimeo URL" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Upload Additional Gallery Images</label>
                        <input type="file" name="gallery_files[]" multiple accept="image/*" class="w-full text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-amber-600 file:text-white file:font-semibold">
                        @if($product->exists && $product->images->isNotEmpty())
                            <div class="flex flex-wrap gap-3 mt-3">
                                @foreach($product->images as $img)
                                    <img src="{{ $img->url() }}" class="w-16 h-20 rounded-lg object-cover border border-slate-200 dark:border-slate-700">
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Product Brochure / Spec Sheet / Care Guide (PDF)</label>
                        <input type="file" name="brochure_file" accept="application/pdf,.pdf" class="w-full text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-rose-600 file:text-white file:font-semibold">
                        @if(!empty(($product->specifications ?? [])['Product Brochure PDF']))
                            <a href="{{ $product->specifications['Product Brochure PDF'] }}" target="_blank" class="inline-flex items-center gap-1.5 mt-2 text-xs font-semibold text-rose-600 hover:underline">
                                📄 View Attached Brochure PDF ↗
                            </a>
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wide">Specifications Table</span>
                        <button type="button" @click="specs.push({key:'', val:''})" class="text-xs text-amber-600 font-semibold">+ Add Spec</button>
                    </div>
                    <template x-for="(sp, idx) in specs" :key="idx">
                        <div class="flex gap-2">
                            <input type="text" name="spec_keys[]" x-model="sp.key" placeholder="Attribute (e.g. Lining)" class="w-1/3 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
                            <input type="text" name="spec_values[]" x-model="sp.val" placeholder="Specification detail" class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
                            <button type="button" @click="specs.splice(idx, 1)" class="text-rose-500 px-2">✕</button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-3">
                <h2 class="font-semibold text-base">Search Engine Optimization (SEO)</h2>
                <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" placeholder="Custom Meta Title" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                <textarea name="meta_description" rows="2" placeholder="Meta Description (150–160 chars)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ old('meta_description', $product->meta_description) }}</textarea>
                <input type="text" name="canonical_url" value="{{ old('canonical_url', $product->canonical_url) }}" placeholder="Canonical URL override (optional)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-xs font-mono">
            </div>
        </div>

        <!-- Right Organization Sidebar -->
        <div class="space-y-6">
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3.5">
                <h3 class="font-semibold text-base">Publishing & Badges</h3>
                <div>
                    <label class="block text-xs font-medium mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        @foreach(['published' => 'Published', 'draft' => 'Draft', 'scheduled' => 'Scheduled', 'archived' => 'Archived'] as $sk => $sl)
                            <option value="{{ $sk }}" @selected(old('status', $product->status) === $sk)>{{ $sl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Visibility</label>
                    <select name="visibility" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        @foreach(['visible' => 'Catalog & Search', 'catalog' => 'Catalog Only', 'search' => 'Search Only', 'hidden' => 'Hidden'] as $vk => $vl)
                            <option value="{{ $vk }}" @selected(old('visibility', $product->visibility) === $vk)>{{ $vl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Scheduled Publish Date</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $product->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Display Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                </div>
                <div class="space-y-1.5 pt-2 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured Product</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new))> New Arrival Badge</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_trending" value="1" @checked(old('is_trending', $product->is_trending))> Trending Piece</label>
                </div>
            </div>

            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3.5">
                <h3 class="font-semibold text-base">Taxonomy & Merchandising</h3>
                <div>
                    <label class="block text-xs font-medium mb-1">Primary Category</label>
                    <select name="primary_category_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        <option value="">Select Category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('primary_category_id', $product->primary_category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Brand</label>
                    <select name="brand_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        <option value="">Select Brand</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Collections</label>
                    <div class="max-h-32 overflow-y-auto space-y-1 text-xs p-2 rounded-xl bg-slate-50 dark:bg-slate-950">
                        @php $selCols = $product->exists ? $product->collections->pluck('id')->all() : []; @endphp
                        @foreach($collections as $col)
                            <label class="flex items-center gap-2"><input type="checkbox" name="collection_ids[]" value="{{ $col->id }}" @checked(in_array($col->id, $selCols))> {{ $col->name }}</label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tags (Comma-separated)</label>
                    <input type="text" name="tags_csv" value="{{ old('tags_csv', implode(', ', $product->tags ?? [])) }}" placeholder="leather, cabin, executive" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Related & Upsell Products</label>
                    @php $selRel = $product->exists ? $product->relatedProducts->pluck('id')->all() : []; @endphp
                    <select name="related_ids[]" multiple class="w-full h-28 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent p-2 text-xs">
                        @foreach($allProducts as $ap)
                            <option value="{{ $ap->id }}" @selected(in_array($ap->id, $selRel))>{{ $ap->name }} ({{ $ap->sku }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</form>

@if($product->exists)
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Permanently delete this product?')" class="mt-4">
        @csrf @method('DELETE')
        <button class="text-xs text-rose-600 hover:underline">Delete Product Permanently</button>
    </form>
@endif
@endsection
