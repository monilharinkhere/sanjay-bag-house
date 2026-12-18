@extends('layouts.admin')
@section('title', 'Orders & Returns')
@section('breadcrumbs')<span>Orders</span>@endsection

@section('content')
<div x-data="{ selectedIds: [] }" class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Order Management & Returns</h1>
            <p class="text-sm text-slate-500">11-stage order workflow, GST invoicing, packing slips, shipment tracking, and return restocking.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.export') }}" class="px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold">Export CSV</a>
            <a href="{{ route('admin.orders.create') }}" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold">+ Create Manual Order</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Order #, customer, email, AWB..." class="flex-1 min-w-52 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All 11 Order Statuses</option>
            @foreach($statuses as $sk => $sl)
                <option value="{{ $sk }}" @selected(request('status') === $sk)>{{ $sl }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All Payment Statuses</option>
            @foreach($paymentStatuses as $pk => $pl)
                <option value="{{ $pk }}" @selected(request('payment_status') === $pk)>{{ $pl }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Filter</button>
    </form>

    <form method="POST" action="{{ route('admin.orders.bulk') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
        @csrf
        <div x-cloak x-show="selectedIds.length > 0" class="px-4 py-2.5 bg-amber-500/10 border-b border-amber-500/30 flex items-center justify-between text-xs">
            <span class="font-semibold"><span x-text="selectedIds.length"></span> order(s) selected</span>
            <div class="flex items-center gap-2">
                <select name="status" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-2.5 py-1">
                    @foreach($statuses as $sk => $sl)<option value="{{ $sk }}">Set: {{ $sl }}</option>@endforeach
                </select>
                <button class="px-3.5 py-1 rounded-lg bg-amber-600 text-white font-semibold">Apply</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left w-10"><input type="checkbox" @change="selectedIds = $event.target.checked ? {{ $orders->pluck('id')->toJson() }} : []"></th>
                        <th class="px-4 py-3 text-left">Order #</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Payment</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($orders as $o)
                        <tr>
                            <td class="px-4 py-3"><input type="checkbox" name="order_ids[]" value="{{ $o->id }}" x-model.number="selectedIds"></td>
                            <td class="px-4 py-3 text-xs">
                                <a href="{{ route('admin.orders.show', $o) }}" class="font-bold text-amber-600 hover:underline">{{ $o->order_number }}</a>
                                <div class="text-slate-400">{{ ($o->placed_at ?? $o->created_at)?->format('d M Y, H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium">{{ $o->customer_name }}</div>
                                <div class="text-slate-400">{{ $o->customer_email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold uppercase">{{ $statuses[$o->status] ?? $o->status }}</td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ $o->payment_method_title }}</div>
                                <div class="text-slate-400 uppercase text-[10px]">{{ $o->payment_status }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-right font-bold">@money((float) $o->grand_total)</td>
                            <td class="px-4 py-3 text-xs text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $o) }}" class="text-amber-600 font-semibold hover:underline">Manage</a>
                                <a href="{{ route('admin.orders.packing-slip', $o) }}" target="_blank" class="text-slate-400 hover:underline">Slip</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-12 text-center text-xs text-slate-400">No orders match your filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $orders->links() }}</div>
    </form>

    @if($pendingReturns->isNotEmpty())
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-amber-400 p-5 space-y-3">
            <h2 class="font-bold text-sm">Active Return & Refund Requests ({{ $pendingReturns->count() }})</h2>
            @foreach($pendingReturns as $ret)
                <form method="POST" action="{{ route('admin.returns.process', $ret) }}" class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-950 text-xs">
                    @csrf
                    <div>
                        <span class="font-bold">{{ $ret->return_number }}</span> (Order {{ $ret->order?->order_number }}) — {{ $ret->reason }} ({{ $ret->resolution_type }})
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.01" name="refund_amount" value="{{ $ret->refund_amount }}" class="w-28 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1">
                        <label class="inline-flex items-center gap-1"><input type="checkbox" name="restock_items" value="1" checked> Restock</label>
                        <select name="status" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1">
                            <option value="approved">Approve</option>
                            <option value="received">Mark Received</option>
                            <option value="refunded">Complete Refund</option>
                            <option value="rejected">Reject</option>
                        </select>
                        <button class="px-3 py-1 rounded-lg bg-amber-600 text-white font-semibold">Process</button>
                    </div>
                </form>
            @endforeach
        </div>
    @endif
</div>
@endsection
