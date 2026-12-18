@extends('layouts.admin')
@section('title', 'Inventory Management')
@section('breadcrumbs')<span>Inventory Ledger</span>@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Inventory & Stock Control</h1>
            <p class="text-sm text-slate-500">Product & variant stock levels, atomic adjustments, bulk updates, and audit ledger.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.inventory.export') }}" class="px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold">Export CSV Report</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs text-slate-500 uppercase font-semibold">Tracked SKUs</div>
            <div class="text-2xl font-bold mt-1">{{ $summary['total_skus'] }}</div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-xs text-slate-500 uppercase font-semibold">Available Units</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($summary['total_units']) }}</div>
        </div>
        <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="rounded-2xl bg-amber-500/10 border border-amber-500/30 p-4">
            <div class="text-xs text-amber-700 dark:text-amber-300 uppercase font-semibold">Low-Stock SKUs</div>
            <div class="text-2xl font-bold mt-1">{{ $summary['low_stock'] }}</div>
        </a>
        <a href="{{ route('admin.inventory.index', ['filter' => 'out']) }}" class="rounded-2xl bg-rose-500/10 border border-rose-500/30 p-4">
            <div class="text-xs text-rose-700 dark:text-rose-300 uppercase font-semibold">Out of Stock</div>
            <div class="text-2xl font-bold mt-1">{{ $summary['out_of_stock'] }}</div>
        </a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Bulk Stock Table -->
        <div class="xl:col-span-2 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-1 text-xs font-semibold">
                    <a href="{{ route('admin.inventory.index') }}" class="px-3 py-1.5 rounded-lg {{ $filter === 'all' ? 'bg-slate-900 dark:bg-amber-600 text-white' : '' }}">All</a>
                    <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="px-3 py-1.5 rounded-lg {{ $filter === 'low' ? 'bg-slate-900 dark:bg-amber-600 text-white' : '' }}">Low Stock</a>
                    <a href="{{ route('admin.inventory.index', ['filter' => 'out']) }}" class="px-3 py-1.5 rounded-lg {{ $filter === 'out' ? 'bg-slate-900 dark:bg-amber-600 text-white' : '' }}">Out of Stock</a>
                </div>

                <form method="GET" class="flex gap-2">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search SKU or name..." class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-xs">
                    <button class="px-3.5 py-1.5 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Search</button>
                </form>
            </div>

            <form method="POST" action="{{ route('admin.inventory.bulk') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Product / SKU</th>
                                <th class="px-4 py-3 text-left">Type</th>
                                <th class="px-4 py-3 text-left">Stock</th>
                                <th class="px-4 py-3 text-left">Threshold</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($products as $p)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-xs">{{ $p->name }}</div>
                                        <div class="font-mono text-[11px] text-slate-400">{{ $p->sku }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-xs capitalize">{{ $p->product_type }}</td>
                                    <td class="px-4 py-3">
                                        @if($p->product_type === 'simple')
                                            <input type="number" name="stocks[{{ $p->id }}]" value="{{ $p->stock_quantity }}" min="0"
                                                   class="w-24 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1 text-xs font-semibold">
                                        @else
                                            <span class="text-xs font-semibold">{{ $p->stock_quantity }} ({{ $p->variants->count() }} variants)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-500">{{ $p->low_stock_threshold }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">No inventory items match filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div>{{ $products->links() }}</div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Save Bulk Stock Changes</button>
                </div>
            </form>
        </div>

        <!-- Right: Manual Stock Adjustment + Movement History -->
        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.inventory.adjust') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h2 class="font-semibold text-base">Record Stock Adjustment</h2>
                <select name="product_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                    @foreach(\App\Models\Product::orderBy('name')->get(['id', 'name', 'sku']) as $sp)
                        <option value="{{ $sp->id }}">{{ $sp->name }} ({{ $sp->sku }})</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <select name="mode" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                        <option value="delta">Add / Subtract (+/-)</option>
                        <option value="set">Set Exact Count</option>
                    </select>
                    <input type="number" name="quantity" required placeholder="e.g. 10 or -2" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                </div>
                <input type="text" name="reason" placeholder="Reason (e.g. New batch received, QC audit)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Apply Stock Adjustment</button>
            </form>

            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
                <h3 class="font-semibold text-base mb-3">Recent Inventory Movements</h3>
                <div class="space-y-2.5 max-h-96 overflow-y-auto text-xs">
                    @forelse($movements as $mv)
                        <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $mv->product?->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $mv->type }} · {{ $mv->reason }}</div>
                            </div>
                            <div class="text-right whitespace-nowrap">
                                <div class="font-mono font-bold {{ $mv->quantity_change >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $mv->quantity_change >= 0 ? '+' : '' }}{{ $mv->quantity_change }}
                                </div>
                                <div class="text-[10px] text-slate-400">{{ $mv->quantity_before }} → {{ $mv->quantity_after }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400 text-center py-4">No movements logged yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
