@extends('layouts.storefront')
@section('meta_title', 'Secure Checkout — '.$siteSettings['store_name'])

@section('content')
<div x-data="{
        name: @js(old('customer_name', $defaultAddr?->recipient_name ?? auth()->user()?->name ?? '')),
        email: @js(old('customer_email', auth()->user()?->email ?? '')),
        phone: @js(old('customer_phone', $defaultAddr?->phone ?? auth()->user()?->phone ?? '')),
        line1: @js(old('line1', $defaultAddr?->line1 ?? '')),
        line2: @js(old('line2', $defaultAddr?->line2 ?? '')),
        city: @js(old('city', $defaultAddr?->city ?? '')),
        state: @js(old('state', $defaultAddr?->state ?? 'Gujarat')),
        postalCode: @js(old('postal_code', $defaultAddr?->postal_code ?? '')),
        rates: @js($shipQuote['rates'] ?? []),
        serviceable: @js($shipQuote['serviceable'] ?? true),
        serviceMsg: @js($shipQuote['message'] ?? ''),
        selectedShippingId: {{ $shipQuote['rates'][0]['id'] ?? 'null' }},
        selectedPayment: '{{ old('payment_method_code', $paymentMethods->first()?->code ?? 'cod') }}',
        fillAddress(a) {
            this.name = a.recipient_name; this.phone = a.phone; this.line1 = a.line1; this.line2 = a.line2 || '';
            this.city = a.city; this.state = a.state; this.postalCode = a.postal_code;
            this.refreshShipping();
        },
        async refreshShipping() {
            const r = await fetch(`/cart/shipping-estimate?postal_code=${encodeURIComponent(this.postalCode)}&state=${encodeURIComponent(this.state)}`, { headers: { Accept: 'application/json' } });
            if (r.ok) {
                const q = await r.json();
                this.serviceable = q.serviceable;
                this.serviceMsg = q.message || '';
                this.rates = q.rates || [];
                if (this.rates.length && !this.rates.find(x => x.id === this.selectedShippingId)) {
                    this.selectedShippingId = this.rates[0].id;
                }
            }
        },
        get shippingCost() {
            const found = this.rates.find(r => r.id === this.selectedShippingId);
            return found ? Number(found.cost) : 0;
        }
     }" class="store-container py-12 lg:py-16">

    <h1 class="font-editorial text-4xl font-semibold mb-8">Secure Atelier Checkout</h1>

    <form method="POST" action="{{ route('checkout.place') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        @csrf
        <div class="lg:col-span-7 space-y-8">
            @if($addresses->isNotEmpty())
                <div class="p-5 border theme-border theme-surface space-y-3">
                    <div class="text-xs font-bold uppercase tracking-widest">Saved Delivery Addresses</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($addresses as $addr)
                            <button type="button" @click='fillAddress(@json($addr))' class="p-3 border theme-border text-left text-xs hover:border-[var(--color-primary)] transition cursor-pointer">
                                <div class="font-semibold">{{ $addr->label }} — {{ $addr->recipient_name }}</div>
                                <div class="theme-muted truncate">{{ $addr->line1 }}, {{ $addr->city }} {{ $addr->postal_code }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Contact & Shipping Address -->
            <div class="p-6 sm:p-8 border theme-border theme-surface space-y-4 text-xs">
                <h2 class="font-editorial text-2xl font-semibold">1. Contact & Delivery Destination</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block mb-1 font-semibold">Full Name *</label><input type="text" name="customer_name" x-model="name" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 font-semibold">Email Address *</label><input type="email" name="customer_email" x-model="email" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 font-semibold">Mobile Phone *</label><input type="text" name="customer_phone" x-model="phone" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 font-semibold">Company GSTIN (Optional for B2B Tax Credit)</label><input type="text" name="customer_gstin" value="{{ old('customer_gstin') }}" placeholder="24AAAAA0000A1Z5" class="w-full border theme-border bg-transparent px-3.5 py-2.5 uppercase font-mono"></div>
                </div>

                <div><label class="block mb-1 font-semibold">Address Line 1 *</label><input type="text" name="line1" x-model="line1" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                <div><label class="block mb-1 font-semibold">Apartment, Suite, Landmark (Optional)</label><input type="text" name="line2" x-model="line2" class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div><label class="block mb-1 font-semibold">City *</label><input type="text" name="city" x-model="city" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 font-semibold">State *</label><input type="text" name="state" x-model="state" @change="refreshShipping()" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 font-semibold">PIN Code *</label><input type="text" name="postal_code" x-model="postalCode" @input.debounce.350ms="refreshShipping()" required class="w-full border theme-border bg-transparent px-3.5 py-2.5"></div>
                </div>

                <label class="flex items-center gap-2 pt-2 theme-muted">
                    <input type="checkbox" name="marketing_consent" value="1" checked>
                    Send order dispatch updates and private collection previews via email.
                </label>
            </div>

            <!-- Shipping Method Selection -->
            <div class="p-6 sm:p-8 border theme-border theme-surface space-y-4 text-xs">
                <h2 class="font-editorial text-2xl font-semibold">2. Insured Delivery Method</h2>
                <template x-if="!serviceable">
                    <div class="p-4 border border-rose-400 bg-rose-50 text-rose-900" x-text="serviceMsg"></div>
                </template>
                <div class="space-y-2.5">
                    <template x-for="rate in rates" :key="rate.code">
                        <label class="flex items-center justify-between p-4 border theme-border cursor-pointer hover:border-[var(--color-primary)]">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="shipping_method_id" :value="rate.id" x-model="selectedShippingId">
                                <span>
                                    <strong class="block text-sm" x-text="rate.name"></strong>
                                    <span class="theme-muted" x-text="'Estimated arrival: ' + rate.eta"></span>
                                </span>
                            </span>
                            <span class="font-semibold text-sm" x-text="rate.formatted_cost"></span>
                        </label>
                    </template>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="p-6 sm:p-8 border theme-border theme-surface space-y-4 text-xs">
                <h2 class="font-editorial text-2xl font-semibold">3. Payment Method</h2>
                <div class="space-y-3">
                    @foreach($paymentMethods as $pm)
                        <label class="block p-4 border theme-border cursor-pointer hover:border-[var(--color-primary)]">
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="payment_method_code" value="{{ $pm->code }}" x-model="selectedPayment">
                                    <strong class="text-sm">{{ $pm->display_name }}</strong>
                                </span>
                                @if($pm->extra_fee > 0)
                                    <span class="text-[11px] theme-muted">+@money((float) $pm->extra_fee) handling</span>
                                @endif
                            </div>
                            @if($pm->description)
                                <p class="theme-muted mt-1.5 pl-6">{{ $pm->description }}</p>
                            @endif
                        </label>
                    @endforeach
                </div>

                <div class="pt-2">
                    <label class="block mb-1 font-semibold">Gift Message / Delivery Instructions (Optional)</label>
                    <textarea name="customer_notes" rows="2" class="w-full border theme-border bg-transparent px-3.5 py-2">{{ old('customer_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Order Summary -->
        <div class="lg:col-span-5 lg:sticky lg:top-28 p-6 sm:p-8 border theme-border theme-surface space-y-5">
            <h2 class="font-editorial text-2xl font-semibold">Bag Summary ({{ $summary['count'] }})</h2>
            <div class="divide-y theme-border max-h-72 overflow-y-auto">
                @foreach($summary['items'] as $it)
                    <div class="py-3 flex items-center gap-3 text-xs">
                        <img src="{{ $it['image'] }}" class="w-12 h-14 object-cover bg-[var(--color-surface-alt)]">
                        <div class="flex-1 min-w-0">
                            <div class="font-medium truncate">{{ $it['name'] }}</div>
                            @if($it['variant_name'])<div class="theme-muted">{{ $it['variant_name'] }}</div>@endif
                            <div class="theme-muted">Qty: {{ $it['quantity'] }}</div>
                        </div>
                        <div class="font-semibold">{{ $it['formatted_line_total'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="space-y-2 text-xs pt-3 border-t theme-border">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ $summary['formatted_subtotal'] }}</span></div>
                @if($summary['discount_total'] > 0)
                    <div class="flex justify-between text-emerald-700"><span>Coupon ({{ $summary['coupon_code'] }})</span><span>-{{ $summary['formatted_discount'] }}</span></div>
                @endif
                <div class="flex justify-between">
                    <span>Shipping</span>
                    <span x-text="shippingCost <= 0 ? 'Complimentary' : ('{{ $siteSettings['currency_symbol'] ?? '₹' }}' + shippingCost.toFixed(2))"></span>
                </div>
                <div class="flex justify-between theme-muted">
                    <span>GST ({{ $summary['tax_rate'] }}% {{ $summary['tax_breakdown']['inclusive'] ? 'incl.' : 'excl.' }})</span>
                    <span>{{ $summary['formatted_tax'] }}</span>
                </div>
                <div class="flex justify-between font-bold text-base pt-3 border-t theme-border">
                    <span>Payable Total</span>
                    <span x-text="'{{ $siteSettings['currency_symbol'] ?? '₹' }}' + ({{ (float) $summary['grand_total'] }} + shippingCost).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                </div>
            </div>

            <button type="submit" :disabled="!serviceable" class="btn-luxury-primary w-full py-4 disabled:opacity-40">
                Complete Secure Order →
            </button>
            <p class="text-[11px] text-center theme-muted">256-bit SSL encrypted checkout · Verified authentic craftsmanship</p>
        </div>
    </form>
</div>
@endsection
