@extends('layouts.admin')
@section('title', 'Order '.$order->order_number)
@section('breadcrumbs')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-600">Orders</a>
    <span>/</span><span>{{ $order->order_number }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Order {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500">Invoice: {{ $order->invoice_number }} · Placed {{ ($order->placed_at ?? $order->created_at)?->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">GST Invoice ↗</a>
            <a href="{{ route('admin.orders.packing-slip', $order) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Packing Slip ↗</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Line Items -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
                <h2 class="font-semibold text-sm mb-3">Ordered Pieces</h2>
                <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @foreach($order->items as $it)
                        <div class="py-3 flex justify-between items-center">
                            <div>
                                <div class="font-semibold">{{ $it->product_name }} @if($it->variant_name)({{ $it->variant_name }})@endif</div>
                                <div class="text-slate-400">SKU: {{ $it->sku }} · HSN: {{ $it->hsn_code ?: '4202' }} · Qty: {{ $it->quantity }}</div>
                            </div>
                            <div class="font-bold">@money((float) $it->line_total)</div>
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-slate-200 dark:border-slate-800 pt-3 mt-3 space-y-1 text-xs">
                    <div class="flex justify-between"><span>Subtotal</span><span>@money((float) $order->subtotal)</span></div>
                    @if($order->discount_total > 0)<div class="flex justify-between text-emerald-600"><span>Discount ({{ $order->coupon_code }})</span><span>-@money((float) $order->discount_total)</span></div>@endif
                    <div class="flex justify-between"><span>Shipping ({{ $order->shipping_method_name }})</span><span>@money((float) $order->shipping_total)</span></div>
                    <div class="flex justify-between"><span>GST / Tax</span><span>@money((float) $order->tax_total)</span></div>
                    <div class="flex justify-between font-bold text-sm pt-2"><span>Grand Total</span><span>@money((float) $order->grand_total)</span></div>
                </div>
            </div>

            <!-- Notes & Audit Timeline -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                <h2 class="font-semibold text-sm">Order Timeline & Staff Notes</h2>
                <form method="POST" action="{{ route('admin.orders.notes', $order) }}" class="flex gap-2 text-xs">
                    @csrf
                    <input type="text" name="note" required placeholder="Add internal note or customer update..." class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_customer_visible" value="1"> Visible to Customer</label>
                    <button class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-600 text-white font-semibold">Add</button>
                </form>

                <div class="space-y-3 text-xs">
                    @foreach($order->timelines as $tl)
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 flex justify-between">
                            <div>
                                <div class="font-semibold">{{ $tl->title }} @if(!$tl->is_customer_visible)<span class="text-amber-600">[Internal]</span>@endif</div>
                                @if($tl->note)<div class="text-slate-500 mt-0.5">{{ $tl->note }}</div>@endif
                            </div>
                            <span class="text-slate-400 shrink-0">{{ $tl->created_at?->format('d M H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Workflow Controls -->
        <div class="space-y-6 text-xs">
            <!-- 11-Status Workflow -->
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h3 class="font-bold text-sm">Lifecycle Status</h3>
                <select name="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-semibold">
                    @foreach($statuses as $sk => $sl)
                        <option value="{{ $sk }}" @selected($order->status === $sk)>{{ $sl }}</option>
                    @endforeach
                </select>
                <input type="text" name="note" placeholder="Optional transition reason / note" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_customer_visible" value="1" checked> Notify customer on timeline</label>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Update Order Status</button>
            </form>

            <!-- Courier Tracking -->
            <form method="POST" action="{{ route('admin.orders.tracking', $order) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h3 class="font-bold text-sm">Courier & Tracking</h3>
                <input type="text" name="courier_name" value="{{ $order->courier_name }}" placeholder="Courier (BlueDart, Delhivery, DHL)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="AWB / Tracking Number" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <input type="text" name="tracking_url" value="{{ $order->tracking_url }}" placeholder="Tracking URL" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <button class="w-full py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-semibold">Save Tracking</button>
            </form>

            <!-- Payment Verification -->
            <form method="POST" action="{{ route('admin.orders.payment', $order) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h3 class="font-bold text-sm">Payment Verification</h3>
                <select name="payment_status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    @foreach($paymentStatuses as $pk => $pl)
                        <option value="{{ $pk }}" @selected($order->payment_status === $pk)>{{ $pl }}</option>
                    @endforeach
                </select>
                <input type="text" name="transaction_reference" placeholder="UTR / Bank / Gateway Reference" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <input type="number" step="0.01" name="amount" value="{{ $order->grand_total }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <button class="w-full py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-semibold">Record Payment</button>
            </form>

            <!-- Customer & Shipping Card -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-1.5">
                <h3 class="font-bold text-sm mb-1">Delivery Address</h3>
                <div class="font-semibold">{{ $order->customer_name }}</div>
                <div>{{ $order->shipping_address['line1'] ?? '' }}</div>
                <div>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}</div>
                <div class="text-slate-400">{{ $order->customer_phone }} · {{ $order->customer_email }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
