@extends('layouts.admin')
@section('title', 'Customer: '.$customer->name)
@section('breadcrumbs')
    <a href="{{ route('admin.customers.index') }}" class="hover:text-amber-600">Customers</a>
    <span>/</span><span>{{ $customer->name }}</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-4 text-xs">
        @csrf @method('PUT')
        <h2 class="font-bold text-base">CRM Profile & Segmentation</h2>
        <div><label class="block mb-1 font-medium">Name</label><input type="text" name="name" value="{{ $customer->name }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
        <div><label class="block mb-1 font-medium">Phone</label><input type="text" name="phone" value="{{ $customer->phone }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block mb-1 font-medium">Customer Group</label>
                <select name="customer_group_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <option value="">Standard</option>
                    @foreach($groups as $g)
                        <option value="{{ $g->id }}" @selected($customer->customer_group_id == $g->id)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1 font-medium">Account Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <option value="active" @selected($customer->status === 'active')>Active</option>
                    <option value="blocked" @selected($customer->status === 'blocked')>Blocked</option>
                </select>
            </div>
        </div>
        <div><label class="block mb-1 font-medium">CRM Tags (comma-separated)</label><input type="text" name="tags_csv" value="{{ implode(', ', $customer->tags ?? []) }}" placeholder="VIP, Corporate, Repeat" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
        <div><label class="block mb-1 font-medium">Internal Concierge Notes</label><textarea name="admin_notes" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">{{ $customer->admin_notes }}</textarea></div>
        <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Save Customer</button>
    </form>

    <div class="lg:col-span-2 space-y-6">
        <div class="grid grid-cols-3 gap-4">
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
                <div class="text-xs text-slate-400">Lifetime Spend</div>
                <div class="text-xl font-bold mt-1">@money((float) $orders->where('payment_status', 'paid')->sum('grand_total'))</div>
            </div>
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
                <div class="text-xs text-slate-400">Total Orders</div>
                <div class="text-xl font-bold mt-1">{{ $orders->count() }}</div>
            </div>
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4">
                <div class="text-xs text-slate-400">Saved Addresses</div>
                <div class="text-xl font-bold mt-1">{{ $customer->addresses->count() }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <h3 class="font-semibold text-sm mb-3">Order History</h3>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                @forelse($orders as $o)
                    <div class="py-2.5 flex justify-between items-center">
                        <div>
                            <a href="{{ route('admin.orders.show', $o) }}" class="font-semibold text-amber-600 hover:underline">{{ $o->order_number }}</a>
                            <span class="text-slate-400 ml-2">{{ $o->created_at?->format('d M Y') }}</span>
                        </div>
                        <div>
                            <span class="uppercase mr-3">{{ $o->status }}</span>
                            <strong>@money((float) $o->grand_total)</strong>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 py-4">No orders placed yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
