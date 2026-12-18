@extends('layouts.admin')
@section('title', 'Product Catalog')
@section('breadcrumbs')<span>Products</span>@endsection

@section('content')
<div x-data="{ importOpen: false, selectedIds: [] }" class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Product Catalog</h1>
            <p class="text-sm text-slate-500">Manage simple & variable products, variants, pricing, inventory, CSV import/export, and reviews.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.products.export') }}" class="px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold">Export CSV</a>
            <button @click="importOpen = !importOpen" class="px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold cursor-pointer">Import CSV</button>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">+ Add Product</a>
        </div>
    </div>

    <!-- CSV Import Drawer -->
    <form x-cloak x-show="importOpen" method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data"
          class="rounded-2xl bg-white dark:bg-slate-900 border border-amber-400 p-5 flex flex-wrap items-center justify-between gap-4">
        @csrf
        <div class="text-xs space-y-1">
            <div class="font-semibold text-sm">Import Products from CSV</div>
            <div class="text-slate-500">Columns supported: <code>sku, name, slug, product_type, status, category, regular_price, sale_price, cost_price, stock_quantity, hsn_code, short_description</code></div>
        </div>
        <div class="flex items-center gap-3">
            <input type="file" name="csv_file" accept=".csv,.txt" required class="text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold">Run Import</button>
        </div>
    </form>

    <!-- Search & Filter Bar -->
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product name or SKU..."
               class="flex-1 min-w-52 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
        <select name="category_id" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All Categories</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All Statuses</option>
            @foreach(['published', 'draft', 'scheduled', 'archived'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Filter</button>
    </form>

    <!-- Bulk Operations Form -->
    <form method="POST" action="{{ route('admin.products.bulk') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
        @csrf
        <div x-cloak x-show="selectedIds.length > 0" class="px-4 py-2.5 bg-amber-500/10 border-b border-amber-500/30 flex items-center justify-between gap-4 text-xs">
            <span class="font-semibold"><span x-text="selectedIds.length"></span> product(s) selected</span>
            <div class="flex items-center gap-2">
                <select name="action" required class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-2.5 py-1">
                    <option value="publish">Publish Selected</option>
                    <option value="draft">Move to Draft</option>
                    <option value="feature">Mark Featured</option>
                    <option value="unfeature">Remove Featured</option>
                    <option value="delete">Delete Permanently</option>
                </select>
                <button type="submit" class="px-3.5 py-1 rounded-lg bg-amber-600 text-white font-semibold">Apply</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left w-10">
                            <input type="checkbox" @change="selectedIds = $event.target.checked ? {{ $products->pluck('id')->toJson() }} : []">
                        </th>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-left">SKU / Type</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Price</th>
                        <th class="px-4 py-3 text-left">Stock</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($products as $p)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3">
                                <input type="checkbox" name="product_ids[]" value="{{ $p->id }}" x-model.number="selectedIds">
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->primaryImageUrl() }}" alt="{{ $p->name }}" class="w-11 h-12 rounded-lg object-cover bg-slate-100 shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.edit', $p) }}" class="font-semibold text-xs hover:text-amber-600 block truncate">{{ $p->name }}</a>
                                        @if($p->is_featured)<span class="text-[10px] text-amber-600 font-semibold">★ Featured</span>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-mono">{{ $p->sku }}</div>
                                <div class="text-slate-400 capitalize">{{ $p->product_type }} @if($p->variants->count())({{ $p->variants->count() }} var)@endif</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $p->primaryCategory?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-semibold">@money($p->effectivePrice())</div>
                                @if($p->isOnSale())
                                    <div class="text-[11px] text-slate-400 line-through">@money($p->regular_price)</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $p->stock_quantity <= 0 ? 'bg-rose-500/15 text-rose-600' : ($p->stock_quantity <= $p->low_stock_threshold ? 'bg-amber-500/15 text-amber-600' : 'bg-emerald-500/15 text-emerald-600') }}">
                                    {{ $p->stock_quantity }} in stock
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs capitalize">{{ $p->status }}</td>
                            <td class="px-4 py-3 text-xs text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('product.show', $p->slug) }}" target="_blank" class="text-slate-400 hover:text-amber-600">View</a>
                                <a href="{{ route('admin.products.edit', $p) }}" class="font-semibold text-amber-600 hover:underline">Edit</a>
                                <button type="submit" form="dup-{{ $p->id }}" class="text-slate-500 hover:underline cursor-pointer">Duplicate</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-12 text-center text-sm text-slate-400">No products match your filter. Click "+ Add Product" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">{{ $products->links() }}</div>
    </form>

    @foreach($products as $p)
        <form id="dup-{{ $p->id }}" method="POST" action="{{ route('admin.products.duplicate', $p) }}" class="hidden">@csrf</form>
    @endforeach

    @if($pendingReviews->isNotEmpty())
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <h2 class="font-semibold text-base mb-3">Pending Customer Reviews ({{ $pendingReviews->count() }})</h2>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 space-y-3">
                @foreach($pendingReviews as $rev)
                    <form method="POST" action="{{ route('admin.reviews.moderate', $rev) }}" class="pt-3 flex flex-wrap items-center justify-between gap-4 text-xs">
                        @csrf
                        <div>
                            <div class="font-semibold">{{ $rev->product?->name }} — {{ $rev->rating }}/5 ★ by {{ $rev->reviewer_name }}</div>
                            <div class="text-slate-500 mt-0.5">{{ $rev->comment }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="text" name="admin_reply" placeholder="Atelier reply (optional)" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1">
                            <button name="status" value="approved" class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-semibold">Approve</button>
                            <button name="status" value="rejected" class="px-3 py-1 rounded-lg bg-rose-600 text-white font-semibold">Reject</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
