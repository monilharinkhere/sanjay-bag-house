@extends('layouts.admin')
@section('title', 'Marketing & Promotions')
@section('breadcrumbs')<span>Marketing</span>@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Marketing, Coupons, Flash Sales & Recovery</h1>
        <p class="text-sm text-slate-500">Manage promotional codes, countdown flash sales, storefront banners, newsletter subscribers, and abandoned carts.</p>
    </div>

    <div class="flex flex-wrap gap-2 text-xs">
        @foreach(['coupons' => 'Coupons ('.$coupons->count().')', 'flash_sales' => 'Flash Sales ('.$flashSales->count().')', 'banners' => 'Promo Banners ('.$banners->count().')', 'newsletter' => 'Newsletter ('.$subscribers->total().')', 'abandoned' => 'Abandoned Carts ('.$abandonedCarts->count().')'] as $tk => $tl)
            <a href="{{ route('admin.marketing.index', ['tab' => $tk]) }}" class="px-4 py-2 rounded-xl font-semibold {{ $tab === $tk ? 'bg-amber-600 text-white' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800' }}">{{ $tl }}</a>
        @endforeach
    </div>

    @if($tab === 'coupons')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <form method="POST" action="{{ route('admin.marketing.coupons.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3 text-xs">
                @csrf
                <h2 class="font-bold text-sm">Create Coupon Code</h2>
                <input type="text" name="code" required placeholder="CODE (e.g. MONSOON15)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono uppercase">
                <input type="text" name="name" required placeholder="Campaign Name" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <select name="type" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                        <option value="percentage">Percentage %</option>
                        <option value="fixed_amount">Fixed Discount</option>
                        <option value="free_shipping">Free Shipping</option>
                    </select>
                    <input type="number" step="0.01" name="value" required placeholder="Value" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" step="0.01" name="min_order_amount" placeholder="Min Order ₹" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <input type="number" step="0.01" name="max_discount_amount" placeholder="Max Cap ₹" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                </div>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Save Coupon</button>
            </form>

            <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-950 uppercase text-slate-500"><tr><th class="p-3 text-left">Code</th><th class="p-3 text-left">Offer</th><th class="p-3 text-right">Used</th><th class="p-3 text-center">Status</th><th class="p-3 text-right">Actions</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($coupons as $c)
                            <tr>
                                <td class="p-3 font-mono font-bold">{{ $c->code }}<div class="font-sans font-normal text-slate-400">{{ $c->name }}</div></td>
                                <td class="p-3">{{ $c->type === 'percentage' ? $c->value.'%' : ($c->type === 'free_shipping' ? 'Free Shipping' : '₹'.$c->value) }} @if($c->min_order_amount > 0)(Min ₹{{ number_format($c->min_order_amount) }})@endif</td>
                                <td class="p-3 text-right">{{ $c->used_count }}{{ $c->usage_limit_total ? '/'.$c->usage_limit_total : '' }}</td>
                                <td class="p-3 text-center"><span class="{{ $c->is_active ? 'text-emerald-600' : 'text-slate-400' }} font-semibold">{{ $c->is_active ? 'Active' : 'Paused' }}</span></td>
                                <td class="p-3 text-right space-x-2">
                                    <form method="POST" action="{{ route('admin.marketing.coupons.toggle', $c) }}" class="inline">@csrf<button class="text-amber-600 hover:underline">Toggle</button></form>
                                    <form method="POST" action="{{ route('admin.marketing.coupons.destroy', $c) }}" class="inline">@csrf @method('DELETE')<button class="text-rose-600 hover:underline">Delete</button></form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($tab === 'flash_sales')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.marketing.flash-sales.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h2 class="font-bold text-sm">Launch Flash Sale</h2>
                <input type="text" name="name" required placeholder="Campaign Name" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="subtitle" placeholder="Subtitle" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <select name="discount_type" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"><option value="percentage">Percentage %</option><option value="fixed_amount">Fixed ₹</option></select>
                    <input type="number" step="0.01" name="discount_value" value="15" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                </div>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Launch Campaign</button>
            </form>
            <div class="lg:col-span-2 space-y-3">
                @foreach($flashSales as $fs)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex justify-between items-center">
                        <div><div class="font-bold text-sm">{{ $fs->name }} ({{ $fs->discount_value }}{{ $fs->discount_type === 'percentage' ? '%' : ' INR' }} OFF)</div><div class="text-slate-400">Ends {{ $fs->ends_at?->format('d M Y H:i') }}</div></div>
                        <form method="POST" action="{{ route('admin.marketing.flash-sales.destroy', $fs) }}">@csrf @method('DELETE')<button class="text-rose-600">Delete</button></form>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($tab === 'banners')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.marketing.banners.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h2 class="font-bold text-sm">Add Promotional Banner</h2>
                <input type="text" name="name" required placeholder="Internal Name" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <select name="placement" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <option value="announcement_bar">Top Announcement Bar</option>
                    <option value="shop_top">Shop Header Strip</option>
                    <option value="cart_drawer">Cart Drawer Offer</option>
                    <option value="checkout_banner">Checkout Trust Banner</option>
                </select>
                <input type="text" name="title" required placeholder="Headline Text" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="cta_url" placeholder="Link URL (/shop)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Save Banner</button>
            </form>
            <div class="lg:col-span-2 space-y-3">
                @foreach($banners as $b)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex justify-between items-center">
                        <div><span class="uppercase font-mono text-amber-600">{{ $b->placement }}</span> · <strong>{{ $b->title }}</strong></div>
                        <form method="POST" action="{{ route('admin.marketing.banners.destroy', $b) }}">@csrf @method('DELETE')<button class="text-rose-600">Delete</button></form>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($tab === 'newsletter')
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-4 text-xs">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-sm">Newsletter Subscribers</h2>
                <a href="{{ route('admin.marketing.subscribers.export') }}" class="px-3.5 py-2 rounded-xl bg-amber-600 text-white font-semibold">Export CSV</a>
            </div>
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-950 uppercase text-slate-500"><tr><th class="p-2.5 text-left">Email</th><th class="p-2.5 text-left">Source</th><th class="p-2.5 text-left">Status</th><th class="p-2.5 text-right">Subscribed</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($subscribers as $sub)
                        <tr><td class="p-2.5 font-medium">{{ $sub->email }}</td><td class="p-2.5">{{ $sub->source }}</td><td class="p-2.5">{{ $sub->status }}</td><td class="p-2.5 text-right text-slate-400">{{ $sub->subscribed_at?->format('d M Y') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3 text-xs">
            <h2 class="font-bold text-sm">Active & Abandoned Shopping Carts</h2>
            @forelse($abandonedCarts as $ac)
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 flex justify-between items-center">
                    <div>
                        <strong>{{ $ac->customer_email ?: ($ac->user?->email ?: 'Guest Session #'.$ac->id) }}</strong>
                        — {{ $ac->items->sum('quantity') }} item(s) · Last active {{ $ac->last_activity_at?->diffForHumans() }}
                    </div>
                    <span class="font-bold">@money((float) $ac->items->sum(fn($i) => $i->quantity * $i->unit_price))</span>
                </div>
            @empty
                <p class="text-slate-400 py-6 text-center">No unconverted carts found.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
