<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tax Invoice {{ $order->invoice_number ?? $order->order_number }}</title>
    <link rel="icon" type="image/png" href="{{ $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-slate-900 p-8 max-w-4xl mx-auto text-xs">
    <div class="no-print flex justify-end mb-6">
        <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white font-semibold rounded cursor-pointer">Print / Save PDF</button>
    </div>

    <div class="border border-slate-300 p-8 space-y-6">
        <div class="flex justify-between items-start border-b border-slate-200 pb-6">
            <div>
                <div class="inline-flex items-center rounded-xl bg-[#0E1510] px-4 py-2 mb-3" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                    <img src="{{ $siteSettings['logo_path'] ?: asset('images/brand/nsb6-horizontal.png') }}" alt="{{ $siteSettings['store_name'] }}" class="h-9 w-auto object-contain">
                </div>
                <h1 class="text-xl font-bold uppercase tracking-wide">{{ $siteSettings['business_legal_name'] ?: $siteSettings['store_name'] }}</h1>
                <p class="text-slate-600 mt-1">{{ $siteSettings['business_address_line1'] }}, {{ $siteSettings['business_city'] }}, {{ $siteSettings['business_state'] }} {{ $siteSettings['business_postal_code'] }}</p>
                @if(!empty($siteSettings['business_gstin']))<p class="font-mono font-semibold mt-1">GSTIN: {{ $siteSettings['business_gstin'] }}</p>@endif
                <p class="text-slate-500">{{ $siteSettings['store_email'] }} · {{ $siteSettings['support_phone'] }}</p>
            </div>
            <div class="text-right space-y-1">
                <div class="text-lg font-bold uppercase">Tax Invoice</div>
                <div><strong>Invoice #:</strong> {{ $order->invoice_number ?: $order->order_number }}</div>
                <div><strong>Order #:</strong> {{ $order->order_number }}</div>
                <div><strong>Date:</strong> {{ ($order->placed_at ?? $order->created_at)?->format('d M Y') }}</div>
                <div><strong>Payment:</strong> {{ $order->payment_method_title }} ({{ strtoupper($order->payment_status) }})</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <div class="font-bold uppercase text-slate-500 mb-1">Billed To</div>
                <div class="font-semibold">{{ $order->customer_name }}</div>
                <div>{{ $order->billing_address['line1'] ?? '' }}</div>
                <div>{{ $order->billing_address['city'] ?? '' }}, {{ $order->billing_address['state'] ?? '' }} {{ $order->billing_address['postal_code'] ?? '' }}</div>
                <div>Phone: {{ $order->customer_phone }}</div>
                @if($order->customer_gstin)<div class="font-mono font-semibold">Buyer GSTIN: {{ $order->customer_gstin }}</div>@endif
            </div>
            <div>
                <div class="font-bold uppercase text-slate-500 mb-1">Shipped To</div>
                <div class="font-semibold">{{ $order->shipping_address['recipient_name'] ?? $order->customer_name }}</div>
                <div>{{ $order->shipping_address['line1'] ?? '' }}</div>
                <div>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}</div>
            </div>
        </div>

        <table class="w-full border-collapse border border-slate-300">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-slate-300 p-2 text-left">Item Description</th>
                    <th class="border border-slate-300 p-2 text-left">HSN</th>
                    <th class="border border-slate-300 p-2 text-right">Qty</th>
                    <th class="border border-slate-300 p-2 text-right">Unit Price</th>
                    <th class="border border-slate-300 p-2 text-right">Tax</th>
                    <th class="border border-slate-300 p-2 text-right">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $it)
                    <tr>
                        <td class="border border-slate-300 p-2">
                            <div class="font-semibold">{{ $it->product_name }}</div>
                            @if($it->variant_name)<div class="text-slate-500">{{ $it->variant_name }} ({{ $it->sku }})</div>@endif
                        </td>
                        <td class="border border-slate-300 p-2 font-mono">{{ $it->hsn_code ?: '4202' }}</td>
                        <td class="border border-slate-300 p-2 text-right">{{ $it->quantity }}</td>
                        <td class="border border-slate-300 p-2 text-right">@money((float) $it->unit_price)</td>
                        <td class="border border-slate-300 p-2 text-right">@money((float) $it->tax_amount)</td>
                        <td class="border border-slate-300 p-2 text-right font-semibold">@money((float) $it->line_total)</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @php $tb = $order->tax_breakdown ?? []; @endphp
        <div class="flex justify-end">
            <div class="w-72 space-y-1.5">
                <div class="flex justify-between"><span>Subtotal:</span><span>@money((float) $order->subtotal)</span></div>
                @if($order->discount_total > 0)<div class="flex justify-between"><span>Discount:</span><span>-@money((float) $order->discount_total)</span></div>@endif
                <div class="flex justify-between"><span>Shipping:</span><span>@money((float) $order->shipping_total)</span></div>
                @if(($tb['mode'] ?? '') === 'CGST_SGST')
                    <div class="flex justify-between text-slate-600"><span>CGST:</span><span>@money((float) ($tb['cgst'] ?? 0))</span></div>
                    <div class="flex justify-between text-slate-600"><span>SGST:</span><span>@money((float) ($tb['sgst'] ?? 0))</span></div>
                @else
                    <div class="flex justify-between text-slate-600"><span>IGST:</span><span>@money((float) ($tb['igst'] ?? $order->tax_total))</span></div>
                @endif
                <div class="flex justify-between font-bold text-sm border-t border-slate-300 pt-2">
                    <span>Grand Total:</span><span>@money((float) $order->grand_total)</span>
                </div>
            </div>
        </div>

        @if(!empty($siteSettings['invoice_footer_note']))
            <div class="pt-6 border-t border-slate-200 text-center text-slate-500">{{ $siteSettings['invoice_footer_note'] }}</div>
        @endif
    </div>
</body>
</html>
