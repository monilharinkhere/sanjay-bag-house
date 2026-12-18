<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Packing Slip — {{ $order->order_number }}</title>
    <link rel="icon" type="image/png" href="{{ $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-slate-900 p-8 max-w-3xl mx-auto text-xs">
    <div class="no-print flex justify-end mb-4">
        <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white rounded font-semibold cursor-pointer">Print Packing Slip</button>
    </div>
    <div class="border-2 border-slate-900 p-6 space-y-6">
        <div class="flex justify-between border-b border-slate-300 pb-4">
            <div>
                <div class="inline-flex items-center rounded-lg bg-[#0E1510] px-3.5 py-1.5 mb-2" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                    <img src="{{ $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png') }}" alt="{{ $siteSettings['store_name'] }}" class="h-8 w-auto object-contain">
                </div>
                <h1 class="text-lg font-bold uppercase">{{ $siteSettings['store_name'] }} — Dispatch Packing Slip</h1>
                <div>Order: <strong>{{ $order->order_number }}</strong> · Placed: {{ $order->created_at?->format('d M Y') }}</div>
            </div>
            <div class="text-right">
                <div>Payment: <strong>{{ strtoupper($order->payment_method_code) }}</strong></div>
                @if($order->payment_method_code === 'cod')
                    <div class="font-bold text-sm">COLLECT COD: @money((float) $order->grand_total)</div>
                @endif
            </div>
        </div>
        <div>
            <div class="font-bold uppercase text-slate-500">Deliver To</div>
            <div class="text-sm font-bold">{{ $order->shipping_address['recipient_name'] ?? $order->customer_name }}</div>
            <div>{{ $order->shipping_address['line1'] ?? '' }}, {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} — <strong>{{ $order->shipping_address['postal_code'] ?? '' }}</strong></div>
            <div>Phone: {{ $order->customer_phone }}</div>
        </div>
        <table class="w-full border-collapse border border-slate-400">
            <thead class="bg-slate-100"><tr><th class="border border-slate-400 p-2 text-left">SKU</th><th class="border border-slate-400 p-2 text-left">Item</th><th class="border border-slate-400 p-2 text-right">Qty</th><th class="border border-slate-400 p-2 text-center">QC Check</th></tr></thead>
            <tbody>
                @foreach($order->items as $it)
                    <tr>
                        <td class="border border-slate-400 p-2 font-mono">{{ $it->sku }}</td>
                        <td class="border border-slate-400 p-2">{{ $it->product_name }} @if($it->variant_name)({{ $it->variant_name }})@endif</td>
                        <td class="border border-slate-400 p-2 text-right font-bold">{{ $it->quantity }}</td>
                        <td class="border border-slate-400 p-2 text-center">☐</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
