@extends('layouts.admin')
@section('title', 'Categories, Collections & Brands')
@section('breadcrumbs')<span>Categories & Collections</span>@endsection

@section('content')
<div x-data="{ tab: 'categories' }" class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Taxonomy, Collections & Brands</h1>
            <p class="text-sm text-slate-500">Manage unlimited nested categories, manual & rule-based automatic collections, and brands.</p>
        </div>
        <div class="inline-flex rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-1 text-xs font-semibold">
            <button @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-slate-900 dark:bg-amber-600 text-white' : ''" class="px-3.5 py-2 rounded-lg cursor-pointer">Categories ({{ $categories->count() }})</button>
            <button @click="tab = 'collections'" :class="tab === 'collections' ? 'bg-slate-900 dark:bg-amber-600 text-white' : ''" class="px-3.5 py-2 rounded-lg cursor-pointer">Collections ({{ $collections->count() }})</button>
            <button @click="tab = 'brands'" :class="tab === 'brands' ? 'bg-slate-900 dark:bg-amber-600 text-white' : ''" class="px-3.5 py-2 rounded-lg cursor-pointer">Brands ({{ $brands->count() }})</button>
        </div>
    </div>

    <!-- Categories Tab -->
    <div x-show="tab === 'categories'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data"
              class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3.5 h-fit">
            @csrf
            <h2 class="font-semibold text-base">Create Category / Subcategory</h2>
            <div>
                <label class="block text-xs font-medium mb-1">Category Name</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Parent Category (Unlimited Nesting)</label>
                <select name="parent_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    <option value="">None (Top-Level Category)</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->parent ? $c->parent->name.' → ' : '' }}{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1">Storefront Layout</label>
                    <select name="layout_style" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        <option value="editorial">Editorial Showcase</option>
                        <option value="grid">3-Column Grid</option>
                        <option value="sidebar">Filtered Sidebar</option>
                        <option value="bento">Bento Gallery</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs"></textarea>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Image URL or Upload</label>
                <input type="file" name="image_file" accept="image/*" class="text-xs mb-1.5">
                <input type="text" name="image_path" placeholder="/storage/..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
            </div>
            <div class="flex gap-4 text-xs">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_visible" value="1" checked> Visible</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1"> Featured</label>
            </div>
            <input type="text" name="meta_title" placeholder="SEO Meta Title (optional)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Save Category</button>
        </form>

        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($categories as $cat)
                <div x-data="{ editing: false }" class="p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            @if($cat->imageUrl())
                                <img src="{{ $cat->imageUrl() }}" class="w-11 h-11 rounded-lg object-cover bg-slate-100">
                            @endif
                            <div>
                                <div class="font-semibold text-sm">
                                    @if($cat->parent)<span class="text-slate-400 font-normal">{{ $cat->parent->name }} /</span> @endif
                                    {{ $cat->name }}
                                </div>
                                <div class="text-xs text-slate-400">/category/{{ $cat->slug }} · {{ $cat->products_count }} products · Layout: {{ $cat->layout_style }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <a href="{{ route('category.show', $cat->slug) }}" target="_blank" class="text-slate-400 hover:text-amber-600">View</a>
                            <button type="button" @click="editing = !editing" class="px-2.5 py-1 rounded bg-slate-100 dark:bg-slate-800 font-semibold">Edit</button>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Delete category?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 px-2 py-1">Delete</button>
                            </form>
                        </div>
                    </div>

                    <form x-cloak x-show="editing" method="POST" action="{{ route('admin.categories.update', $cat) }}" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $cat->name }}" required class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                        <select name="layout_style" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['editorial', 'grid', 'sidebar', 'bento'] as $ls)
                                <option value="{{ $ls }}" @selected($cat->layout_style === $ls)>{{ ucfirst($ls) }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                        <input type="text" name="description" value="{{ $cat->description }}" placeholder="Description" class="sm:col-span-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                        <input type="file" name="image_file" accept="image/*" class="text-xs">
                        <div class="sm:col-span-3 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_visible" value="1" @checked($cat->is_visible)> Visible</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($cat->is_featured)> Featured</label>
                            </div>
                            <button class="px-3 py-1.5 rounded-lg bg-amber-600 text-white font-semibold">Update</button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No categories created yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Collections Tab -->
    <div x-cloak x-show="tab === 'collections'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form x-data="{ colType: 'manual' }" method="POST" action="{{ route('admin.collections.store') }}" enctype="multipart/form-data"
              class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3.5 h-fit">
            @csrf
            <h2 class="font-semibold text-base">Create Collection</h2>
            <input type="text" name="name" required placeholder="Collection Name (e.g. Executive Travel)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
            <textarea name="description" rows="2" placeholder="Editorial collection narrative" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs"></textarea>
            <div>
                <label class="block text-xs font-medium mb-1">Collection Engine</label>
                <select x-model="colType" name="type" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                    <option value="manual">Manual Curated Selection</option>
                    <option value="automatic">Rule-Based Automatic Collection</option>
                </select>
            </div>

            <div x-show="colType === 'automatic'" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 space-y-2 text-xs">
                <div class="font-semibold">Automatic Matching Rule</div>
                <select name="rule_field" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                    <option value="is_featured">Featured Products</option>
                    <option value="is_new">New Arrivals</option>
                    <option value="on_sale">Products Currently On Sale</option>
                    <option value="price">Price Threshold</option>
                    <option value="tag">Product Tag Matches</option>
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <select name="rule_operator" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                        <option value="=">Equals (=)</option>
                        <option value=">=">At Least (>=)</option>
                        <option value="<=">At Most (<=)</option>
                    </select>
                    <input type="text" name="rule_value" value="1" placeholder="Value" class="rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                </div>
            </div>

            <div x-show="colType === 'manual'" class="max-h-44 overflow-y-auto p-3 rounded-xl bg-slate-50 dark:bg-slate-950 space-y-1.5 text-xs">
                @foreach($products as $p)
                    <label class="flex items-center gap-2"><input type="checkbox" name="product_ids[]" value="{{ $p->id }}"> <span class="truncate">{{ $p->name }}</span></label>
                @endforeach
            </div>

            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_featured" value="1" checked> Feature on Storefront</label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white text-xs font-semibold">Create Collection</button>
        </form>

        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($collections as $col)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-sm flex items-center gap-2">
                            <span>{{ $col->name }}</span>
                            <span class="px-2 py-0.5 text-[10px] uppercase rounded-full {{ $col->type === 'automatic' ? 'bg-blue-500/15 text-blue-600' : 'bg-slate-100 dark:bg-slate-800' }}">{{ $col->type }}</span>
                        </div>
                        <div class="text-xs text-slate-400 mt-0.5">/collection/{{ $col->slug }} · {{ $col->description }}</div>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('collection.show', $col->slug) }}" target="_blank" class="text-amber-600 hover:underline">Preview</a>
                        <form method="POST" action="{{ route('admin.collections.destroy', $col) }}">
                            @csrf @method('DELETE')
                            <button class="text-rose-600">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No collections created yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Brands Tab -->
    <div x-cloak x-show="tab === 'brands'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3.5 h-fit">
            @csrf
            <h2 class="font-semibold text-base">Add Brand / Atelier Line</h2>
            <input type="text" name="name" required placeholder="Brand Name" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
            <textarea name="description" rows="2" placeholder="Heritage summary" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs"></textarea>
            <div>
                <label class="block text-xs font-medium mb-1">Brand Logo (Upload Image or SVG)</label>
                <input type="file" name="logo_file" accept="image/*" class="text-xs">
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_featured" value="1" checked> Featured Brand</label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white text-xs font-semibold">Save Brand</button>
        </form>

        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($brands as $b)
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-sm">{{ $b->name }}</div>
                        <div class="text-xs text-slate-400">{{ $b->products_count }} products</div>
                    </div>
                    <form method="POST" action="{{ route('admin.brands.destroy', $b) }}">
                        @csrf @method('DELETE')
                        <button class="text-xs text-rose-600">Delete</button>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-400">No brands registered yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
