@extends('layouts.admin')
@section('title', 'Create Manual Order')
@section('breadcrumbs')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-600">Orders</a>
    <span>/</span><span>Manual Order</span>
@endsection

@section('content')
<form x-data="{ rows: [{ product_id: '{{ $products->first()?->id }}', quantity: 1, unit_price: '' }] }"
      method="POST" action="{{ route('admin.orders.store') }}" class="max-w-4xl space-y-6 text-xs">
    @csrf
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Create Concierge / Manual Order</h1>
        <button class="px-5 py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Place Manual Order</button>
    </div>

    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <input type="text" name="customer_name" required placeholder="Customer Name" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="email" name="customer_email" required placeholder="Customer Email" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="customer_phone" required placeholder="Phone Number" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="line1" required placeholder="Street Address" class="sm:col-span-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="city" required placeholder="City" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="state" required value="Gujarat" placeholder="State" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="postal_code" required placeholder="PIN Code" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
    </div>

    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-3">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-sm">Order Line Items</h2>
            <button type="button" @click="rows.push({ product_id: '{{ $products->first()?->id }}', quantity: 1, unit_price: '' })" class="text-amber-600 font-semibold">+ Add Line</button>
        </div>
        <template x-for="(r, idx) in rows" :key="idx">
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-center">
                <select :name="`items[${idx}][product_id]`" x-model="r.product_id" class="sm:col-span-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }}) — Stock: {{ $p->stock_quantity }}</option>
                    @endforeach
                </select>
                <input type="number" min="1" :name="`items[${idx}][quantity]`" x-model="r.quantity" placeholder="Qty" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="number" step="0.01" :name="`items[${idx}][unit_price]`" x-model="r.unit_price" placeholder="Custom Price (opt)" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
            </div>
        </template>
    </div>

    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"><option value="confirmed">Confirmed</option><option value="processing">Processing</option></select>
        <select name="payment_status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"><option value="paid">Paid</option><option value="pending">Pending</option></select>
        <input type="hidden" name="payment_method_code" value="manual_bank">
        <input type="number" step="0.01" name="shipping_total" value="0" placeholder="Shipping" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="number" step="0.01" name="discount_total" value="0" placeholder="Discount" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
    </div>
</form>
@endsection
