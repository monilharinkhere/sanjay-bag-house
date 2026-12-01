@extends('layouts.storefront')
@section('meta_title', 'Order Confirmed — '.$order->order_number)

@section('content')
<div class="store-container py-14 lg:py-20 max-w-3xl space-y-8">
    <div class="p-8 sm:p-12 border theme-border theme-surface text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-emerald-600/15 text-emerald-700 mx-auto flex items-center justify-center text-xl font-bold">✓</div>
        <div class="text-xs uppercase tracking-[0.22em] theme-accent font-semibold">Thank You, {{ $order->customer_name }}</div>
        <h1 class="font-editorial text-4xl sm:text-5xl font-semibold">Order {{ $order->order_number }}</h1>
        <p class="text-sm theme-muted">
            Status: <strong class="uppercase">{{ str_replace('_', ' ', $order->status) }}</strong> ·
            Payment: <strong class="uppercase">{{ str_replace('_', ' ', $order->payment_status) }}</strong>
        </p>

        @if(session('razorpay_init'))
            @php $rzp = session('razorpay_init'); @endphp
            <div class="p-5 border border-amber-400 bg-amber-50 text-slate-900 text-xs space-y-3">
                <div class="font-bold">Complete Online Payment via Razorpay</div>
                <button id="rzp-pay-btn" type="button" class="btn-luxury-primary">Pay Now with Razorpay</button>
                <form id="rzp-verify-form" method="POST" action="{{ route('checkout.razorpay.verify', $order->order_number) }}" class="hidden">
                    @csrf
                    <input type="hidden" name="razorpay_order_id" id="rzp_order_id">
                    <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
                    <input type="hidden" name="razorpay_signature" id="rzp_signature">
                </form>
            </div>
            @push('scripts')
            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
            <script>
                document.getElementById('rzp-pay-btn')?.addEventListener('click', function () {
                    const rzp1 = new Razorpay({
                        key: @json($rzp['key_id']),
                        amount: @json($rzp['amount_paise']),
                        currency: @json($rzp['currency']),
                        order_id: @json($rzp['razorpay_order_id']),
                        name: @json($siteSettings['store_name']),
                        handler: function (response) {
                            document.getElementById('rzp_order_id').value = response.razorpay_order_id;
                            document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                            document.getElementById('rzp_signature').value = response.razorpay_signature;
                            document.getElementById('rzp-verify-form').submit();
                        }
                    });
                    rzp1.open();
                });
            </script>
            @endpush
        @endif

        @if($paymentMethod && $paymentMethod->driver === 'manual' && $paymentMethod->instructions)
            <div class="p-5 theme-surface-alt border theme-border text-left text-xs space-y-1.5">
                <div class="font-bold uppercase tracking-wider">Bank / UPI Transfer Instructions</div>
                <p class="whitespace-pre-line theme-muted">{{ $paymentMethod->instructions }}</p>
            </div>
        @endif

        <div class="flex flex-wrap justify-center gap-3 pt-4">
            <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="btn-luxury-outline">Download / Print GST Invoice</a>
            <a href="{{ route('shop') }}" class="btn-luxury-primary">Continue Shopping</a>
        </div>
    </div>

    <div class="p-6 sm:p-8 border theme-border theme-surface space-y-4 text-xs">
        <h2 class="font-bold uppercase tracking-widest">Items Reserved</h2>
        @foreach($order->items as $it)
            <div class="flex justify-between py-2 border-b theme-border">
                <span>{{ $it->product_name }} @if($it->variant_name)({{ $it->variant_name }})@endif × {{ $it->quantity }}</span>
                <strong>@money((float) $it->line_total)</strong>
            </div>
        @endforeach
        <div class="flex justify-between font-bold text-base pt-2">
            <span>Grand Total</span>
            <span>@money((float) $order->grand_total)</span>
        </div>
    </div>
</div>
@endsection
