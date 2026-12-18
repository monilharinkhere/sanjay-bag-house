@extends('layouts.storefront')
@section('meta_title', 'Order '.$order->order_number.' — '.$siteSettings['store_name'])

@section('content')
<div class="store-container py-12 lg:py-16 space-y-8 max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b theme-border pb-6">
        <div>
            <a href="{{ route('account.dashboard') }}" class="text-xs uppercase tracking-widest theme-muted hover:underline">← Back to Account</a>
            <h1 class="font-editorial text-3xl sm:text-4xl font-semibold mt-2">Order {{ $order->order_number }}</h1>
            <p class="text-xs theme-muted">Placed on {{ $order->created_at?->format('d M Y, h:i A') }} · Status: <strong class="uppercase">{{ str_replace('_', ' ', $order->status) }}</strong></p>
        </div>
        <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="btn-luxury-outline !py-2.5 !px-4 !text-xs">Print GST Tax Invoice ↗</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 border theme-border theme-surface divide-y theme-border">
                @foreach($order->items as $item)
                    <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="font-medium">{{ $item->product_name }}</div>
                            @if($item->variant_name)<div class="text-xs theme-muted">{{ $item->variant_name }}</div>@endif
                            <div class="text-xs theme-muted">SKU: {{ $item->sku }} · Qty: {{ $item->quantity }}</div>
                        </div>
                        <div class="font-semibold">@money((float) $item->line_total)</div>
                    </div>
                @endforeach
            </div>

            <div class="p-6 border theme-border theme-surface space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-widest">Order Timeline</h3>
                @foreach($order->timelines as $tl)
                    <div class="text-xs border-l-2 theme-border pl-4 py-1">
                        <div class="font-semibold">{{ $tl->title }}</div>
                        @if($tl->note)<div class="theme-muted">{{ $tl->note }}</div>@endif
                        <div class="text-[11px] theme-muted">{{ $tl->created_at?->format('d M Y, h:i A') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            <div class="p-6 border theme-border theme-surface space-y-2 text-xs">
                <h3 class="font-bold uppercase tracking-widest mb-2">Financial Summary</h3>
                <div class="flex justify-between"><span>Subtotal</span><span>@money((float) $order->subtotal)</span></div>
                @if($order->discount_total > 0)<div class="flex justify-between text-emerald-700"><span>Discount</span><span>-@money((float) $order->discount_total)</span></div>@endif
                <div class="flex justify-between"><span>Shipping</span><span>@money((float) $order->shipping_total)</span></div>
                <div class="flex justify-between"><span>GST / Tax</span><span>@money((float) $order->tax_total)</span></div>
                <div class="flex justify-between font-bold text-sm pt-2 border-t theme-border"><span>Grand Total</span><span>@money((float) $order->grand_total)</span></div>
            </div>

            @if(in_array($order->status, ['delivered', 'shipped']) && $order->returnRequests->isEmpty())
                <form method="POST" action="{{ route('account.orders.return', $order) }}" class="p-6 border theme-border theme-surface space-y-3 text-xs">
                    @csrf
                    <h3 class="font-bold uppercase tracking-widest">Request Return / Exchange</h3>
                    <input type="text" name="reason" required placeholder="Reason for return" class="w-full border theme-border bg-transparent px-3 py-2">
                    <select name="resolution_type" class="w-full border theme-border bg-transparent px-3 py-2">
                        <option value="refund">Original Payment Refund</option>
                        <option value="replacement">Size / Color Exchange</option>
                        <option value="store_credit">Atelier Store Credit</option>
                    </select>
                    <textarea name="customer_notes" rows="2" placeholder="Additional details" class="w-full border theme-border bg-transparent px-3 py-2"></textarea>
                    <button class="btn-luxury-outline w-full">Submit Return Request</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
