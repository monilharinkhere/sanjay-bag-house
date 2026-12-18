@extends('layouts.admin')
@section('title', 'Business Intelligence Dashboard')

@section('content')
@php
    $show = fn (string $key) => in_array($key, $visibleWidgets, true);
    $maxRev = max(1, collect($trendSeries)->max('revenue') ?: 1);
@endphp

<div x-data="{ customizeOpen: false }" class="space-y-6">
    <!-- Header + Date Range + Export + Customize -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Business Intelligence</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Live operational telemetry · Showing <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $rangeLabel }}</span></p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Date Range Selector -->
            <div class="inline-flex rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-1 text-xs font-medium">
                @foreach(['7d' => '7D', '30d' => '30D', '90d' => '90D', '365d' => '1Y', 'all' => 'All'] as $rk => $rl)
                    <a href="{{ route('admin.dashboard', ['range' => $rk]) }}"
                       class="px-3 py-1.5 rounded-lg transition {{ $range === $rk ? 'bg-slate-900 dark:bg-amber-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        {{ $rl }}
                    </a>
                @endforeach
            </div>

            @adminCan('dashboard.export')
            <a href="{{ route('admin.dashboard.export', ['range' => $range]) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold hover:border-amber-500 transition">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
            @endadminCan

            <button @click="customizeOpen = !customizeOpen"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span>Customize Widgets</span>
            </button>
        </div>
    </div>

    <!-- Widget Customizer Drawer -->
    <form x-cloak x-show="customizeOpen" x-transition method="POST" action="{{ route('admin.dashboard.preferences') }}"
          class="rounded-2xl bg-white dark:bg-slate-900 border border-amber-300 dark:border-amber-700/60 p-5 space-y-4 shadow-lg">
        @csrf
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-sm">Customize Dashboard Widgets & Default Period</h3>
            <button type="button" @click="customizeOpen = false" class="text-xs text-slate-400 hover:text-slate-600">Close</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            @foreach($widgetsCatalog as $wKey => $wLabel)
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-medium cursor-pointer">
                    <input type="checkbox" name="visible_widgets[]" value="{{ $wKey }}" @checked($show($wKey))>
                    <span>{{ $wLabel }}</span>
                </label>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2 text-xs">
                <span>Default Date Range:</span>
                <select name="default_range" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                    @foreach(['7d' => 'Last 7 Days', '30d' => 'Last 30 Days', '90d' => 'Last 90 Days', '365d' => 'Last 12 Months', 'all' => 'All Time'] as $rk => $rl)
                        <option value="{{ $rk }}" @selected($range === $rk)>{{ $rl }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Save Preferences</button>
        </div>
    </form>

    @if($show('kpi_cards'))
    <!-- Primary KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span class="font-semibold uppercase tracking-wider">Total Revenue</span>
                <span class="px-2 py-0.5 rounded-full font-semibold {{ ($metrics['revenue_delta'] ?? 0) >= 0 ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-rose-500/15 text-rose-600' }}">
                    {{ ($metrics['revenue_delta'] ?? 0) >= 0 ? '+' : '' }}{{ $metrics['revenue_delta'] }}%
                </span>
            </div>
            <div class="text-2xl font-bold mt-2">@money($metrics['total_revenue'])</div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between text-xs text-slate-500">
                <span>MoM: <strong class="text-slate-700 dark:text-slate-200">{{ $metrics['mom_growth'] >= 0 ? '+' : '' }}{{ $metrics['mom_growth'] }}%</strong></span>
                <span>YoY: <strong class="text-slate-700 dark:text-slate-200">{{ $metrics['yoy_growth'] >= 0 ? '+' : '' }}{{ $metrics['yoy_growth'] }}%</strong></span>
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span class="font-semibold uppercase tracking-wider">Total Orders</span>
                <span class="px-2 py-0.5 rounded-full font-semibold {{ ($metrics['orders_delta'] ?? 0) >= 0 ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-rose-500/15 text-rose-600' }}">
                    {{ ($metrics['orders_delta'] ?? 0) >= 0 ? '+' : '' }}{{ $metrics['orders_delta'] }}%
                </span>
            </div>
            <div class="text-2xl font-bold mt-2">{{ number_format($metrics['total_orders']) }}</div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between text-xs text-slate-500">
                <span>Avg Order Value</span>
                <strong class="text-slate-700 dark:text-slate-200">@money($metrics['average_order_value'])</strong>
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span class="font-semibold uppercase tracking-wider">Total Customers</span>
                <span class="px-2 py-0.5 rounded-full bg-blue-500/15 text-blue-600 dark:text-blue-400 font-semibold">+{{ $metrics['new_customers'] }} new</span>
            </div>
            <div class="text-2xl font-bold mt-2">{{ number_format($metrics['total_customers']) }}</div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between text-xs text-slate-500">
                <span>Active Catalog SKUs</span>
                <strong class="text-slate-700 dark:text-slate-200">{{ number_format($metrics['total_products']) }} products</strong>
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span class="font-semibold uppercase tracking-wider">This Month vs Year</span>
                <span class="text-amber-600 font-semibold">Live Ledger</span>
            </div>
            <div class="text-2xl font-bold mt-2">@money($metrics['this_month_revenue'])</div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between text-xs text-slate-500">
                <span>YTD Revenue</span>
                <strong class="text-slate-700 dark:text-slate-200">@money($metrics['this_year_revenue'])</strong>
            </div>
        </div>
    </div>
    @endif

    @if($show('status_breakdown'))
    <!-- Order Lifecycle Status Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-4 flex items-center justify-between hover:bg-amber-500/15 transition">
            <div>
                <div class="text-xs font-semibold uppercase text-amber-700 dark:text-amber-300">Pending / Active Fulfillment</div>
                <div class="text-xl font-bold mt-1">{{ $metrics['pending_orders'] }}</div>
            </div>
            <span class="text-xs font-semibold text-amber-600">View →</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 p-4 flex items-center justify-between hover:bg-emerald-500/15 transition">
            <div>
                <div class="text-xs font-semibold uppercase text-emerald-700 dark:text-emerald-300">Completed / Delivered</div>
                <div class="text-xl font-bold mt-1">{{ $metrics['completed_orders'] }}</div>
            </div>
            <span class="text-xs font-semibold text-emerald-600">View →</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="rounded-xl bg-rose-500/10 border border-rose-500/30 p-4 flex items-center justify-between hover:bg-rose-500/15 transition">
            <div>
                <div class="text-xs font-semibold uppercase text-rose-700 dark:text-rose-300">Cancelled Orders</div>
                <div class="text-xl font-bold mt-1">{{ $metrics['cancelled_orders'] }}</div>
            </div>
            <span class="text-xs font-semibold text-rose-600">View →</span>
        </a>
        <a href="{{ route('admin.returns.index') }}" class="rounded-xl bg-purple-500/10 border border-purple-500/30 p-4 flex items-center justify-between hover:bg-purple-500/15 transition">
            <div>
                <div class="text-xs font-semibold uppercase text-purple-700 dark:text-purple-300">Returned / Refunded</div>
                <div class="text-xl font-bold mt-1">{{ $metrics['returned_orders'] }}</div>
            </div>
            <span class="text-xs font-semibold text-purple-600">View →</span>
        </a>
    </div>
    @endif

    @if($show('revenue_chart'))
    <!-- Interactive Revenue & Order Velocity Chart -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="font-semibold text-base">Revenue & Daily Order Performance</h2>
                <p class="text-xs text-slate-500">Hover any bar to inspect daily net revenue and order volume</p>
            </div>
            <div class="text-xs text-slate-400">{{ count($trendSeries) }}-day window</div>
        </div>

        <div class="h-56 flex items-end gap-1.5 pt-6 border-b border-slate-100 dark:border-slate-800">
            @foreach($trendSeries as $point)
                @php $pct = max(4, round(($point['revenue'] / $maxRev) * 100)); @endphp
                <div class="flex-1 flex flex-col items-center group relative h-full justify-end">
                    <div class="opacity-0 group-hover:opacity-100 transition pointer-events-none absolute -top-2 z-20 whitespace-nowrap rounded-lg bg-slate-900 text-white text-[11px] px-2.5 py-1 shadow-lg">
                        {{ $point['date'] }}: @money($point['revenue']) ({{ $point['orders'] }} orders)
                    </div>
                    <div style="height: {{ $pct }}%"
                         class="w-full rounded-t-md {{ $point['revenue'] > 0 ? 'bg-amber-600/85 group-hover:bg-amber-500' : 'bg-slate-200 dark:bg-slate-800' }} transition-all"></div>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between text-[11px] text-slate-400 mt-2">
            <span>{{ $trendSeries[0]['date'] ?? '' }}</span>
            <span>{{ $trendSeries[(int) floor(count($trendSeries) / 2)]['date'] ?? '' }}</span>
            <span>{{ $trendSeries[count($trendSeries) - 1]['date'] ?? '' }}</span>
        </div>
    </div>
    @endif

    <!-- Best-Selling Products & Categories -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if($show('best_products'))
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-base">Best-Selling Products</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-amber-600 hover:underline">All Products →</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($bestSellingProducts as $bp)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div class="min-w-0">
                            <div class="font-medium truncate">{{ $bp->product_name }}</div>
                            <div class="text-xs text-slate-400 font-mono">{{ $bp->sku }} · {{ $bp->units_sold }} units sold</div>
                        </div>
                        <div class="font-semibold text-right whitespace-nowrap">@money($bp->revenue)</div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">No product sales recorded in this date window yet.</p>
                @endforelse
            </div>
        </div>
        @endif

        @if($show('best_categories'))
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-base">Best-Performing Categories</h2>
                <a href="{{ route('admin.categories.index') }}" class="text-xs text-amber-600 hover:underline">Manage Categories →</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($bestCategories as $cat)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="font-medium">{{ $cat->name }}</div>
                            <div class="text-xs text-slate-400">{{ (int) $cat->units_sold }} items fulfilled</div>
                        </div>
                        <div class="font-semibold">@money($cat->category_revenue)</div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">No category metrics available yet.</p>
                @endforelse
            </div>
        </div>
        @endif
    </div>

    <!-- Stock Alerts & Payment / Discount Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if($show('stock_alerts'))
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-base">Inventory Replenishment Alerts</h2>
                <a href="{{ route('admin.inventory.index') }}" class="text-xs text-amber-600 hover:underline">Inventory Ledger →</a>
            </div>
            <div class="space-y-2.5">
                @foreach($outOfStockProducts as $oop)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 text-xs">
                        <div>
                            <span class="font-semibold text-rose-700 dark:text-rose-300">{{ $oop->name }}</span>
                            <span class="text-slate-400 ml-1">({{ $oop->sku }})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white font-semibold">Out of Stock</span>
                    </div>
                @endforeach
                @foreach($lowStockProducts as $lsp)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/50 text-xs">
                        <div>
                            <span class="font-semibold">{{ $lsp->name }}</span>
                            <span class="text-slate-400 ml-1">({{ $lsp->sku }})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-700 dark:text-amber-300 font-semibold">{{ $lsp->stock_quantity }} left</span>
                    </div>
                @endforeach
                @if($outOfStockProducts->isEmpty() && $lowStockProducts->isEmpty())
                    <p class="py-8 text-center text-xs text-emerald-600">All tracked SKUs are healthy and above low-stock thresholds.</p>
                @endif
            </div>
        </div>
        @endif

        @if($show('payment_discounts'))
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-5">
            <div>
                <h2 class="font-semibold text-base mb-3">Payment Method Distribution</h2>
                <div class="space-y-2.5">
                    @forelse($paymentStats as $pm)
                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950">
                            <div>
                                <span class="font-semibold">{{ $pm->payment_method_title }}</span>
                                <span class="text-slate-400 ml-1">({{ $pm->orders_count }} orders)</span>
                            </div>
                            <span class="font-bold">@money($pm->total_amount)</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No payment method volume recorded in period.</p>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-sm">Discount & Coupon Performance</h3>
                    <span class="text-xs text-slate-500">{{ $metrics['discounted_orders'] }} orders · @money($metrics['total_discount_given']) saved</span>
                </div>
                <div class="space-y-1.5">
                    @forelse($topCoupons as $cp)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-mono font-semibold text-amber-600">{{ $cp->coupon_code }}</span>
                            <span>{{ $cp->uses }} uses · Net @money($cp->net_revenue)</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No coupon redemptions in this period.</p>
                    @endforelse
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Recent Orders & Recent Customers -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        @if($show('recent_orders'))
        <div class="xl:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h2 class="font-semibold text-base">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-amber-600 hover:underline">Manage All Orders →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Order</th>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Payment</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentOrders as $ro)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3 font-mono text-xs font-semibold">
                                    <a href="{{ route('admin.orders.show', $ro) }}" class="text-amber-600 hover:underline">{{ $ro->order_number }}</a>
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $ro->customer_name }}</td>
                                <td class="px-4 py-3 text-xs"><span class="px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 font-medium">{{ $ro->statusLabel() }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $ro->paymentStatusLabel() }}</td>
                                <td class="px-4 py-3 text-xs font-semibold text-right">@money($ro->grand_total)</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-400">No orders placed yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        @if($show('recent_customers'))
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-base">Recent Customers</h2>
                <a href="{{ route('admin.customers.index') }}" class="text-xs text-amber-600 hover:underline">Directory →</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($recentCustomers as $rc)
                    <a href="{{ route('admin.customers.show', $rc) }}" class="py-3 flex items-center justify-between hover:text-amber-600 transition">
                        <div class="min-w-0">
                            <div class="text-sm font-medium truncate">{{ $rc->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $rc->email }}</div>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $rc->created_at?->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">No customer registrations yet.</p>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
