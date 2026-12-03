@extends('layouts.storefront')
@section('meta_title', 'Track Your Order — '.$siteSettings['store_name'])

@section('content')
<div class="store-container py-14 lg:py-20 max-w-3xl space-y-10">
    <div class="text-center space-y-3">
        <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Insured Dispatch Concierge</div>
        <h1 class="font-editorial text-4xl sm:text-5xl font-semibold">Track Your Order</h1>
        <p class="text-sm theme-muted">Enter your Order Number and billing email or phone number for live shipment updates.</p>
    </div>

    <form method="GET" action="{{ route('order.track') }}" class="p-8 border theme-border theme-surface grid grid-cols-1 sm:grid-cols-3 gap-4">
        <input type="text" name="order_number" value="{{ request('order_number') }}" required placeholder="Order # (e.g. SBH-2026...)" class="border theme-border bg-transparent px-4 py-3 text-sm">
        <input type="text" name="contact" value="{{ request('contact') }}" required placeholder="Billing Email or Phone" class="border theme-border bg-transparent px-4 py-3 text-sm">
        <button type="submit" class="btn-luxury-primary">Locate Order</button>
    </form>

    @if(request()->filled('order_number'))
        @if($order)
            <div class="p-8 border theme-border theme-surface space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b theme-border pb-5">
                    <div>
                        <div class="text-xs uppercase tracking-widest theme-muted">Order Reference</div>
                        <div class="font-editorial text-2xl font-semibold">{{ $order->order_number }}</div>
                    </div>
                    <span class="px-3.5 py-1 text-xs uppercase tracking-widest font-semibold bg-[var(--color-primary)] text-white">
                        {{ str_replace('_', ' ', $order->status) }}
                    </span>
                </div>

                @if($order->tracking_number)
                    <div class="p-4 theme-surface-alt border theme-border text-xs flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <strong>Courier:</strong> {{ $order->courier_name ?: 'Express Partner' }} ·
                            <strong>AWB:</strong> <span class="font-mono">{{ $order->tracking_number }}</span>
                        </div>
                        @if($order->tracking_url)
                            <a href="{{ $order->tracking_url }}" target="_blank" class="underline font-semibold">Open Carrier Tracking ↗</a>
                        @endif
                    </div>
                @endif

                <div class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-widest">Order Progress Timeline</h3>
                    <div class="border-l-2 theme-border pl-5 space-y-4">
                        @foreach($order->timelines as $tl)
                            <div>
                                <div class="text-xs font-semibold">{{ $tl->title }}</div>
                                @if($tl->note)<div class="text-xs theme-muted">{{ $tl->note }}</div>@endif
                                <div class="text-[11px] theme-muted">{{ $tl->created_at?->format('d M Y, h:i A') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="p-8 border border-rose-300 bg-rose-50 text-rose-900 text-sm text-center">
                No matching order found for that Order Number and contact combination.
            </div>
        @endif
    @endif
</div>
@endsection
