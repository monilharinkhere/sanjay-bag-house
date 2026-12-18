@extends('layouts.storefront')
@section('meta_title', 'Shopping Bag — '.$siteSettings['store_name'])

@section('content')
<div x-data="{
        pinCode: '',
        stateName: '',
        shipQuote: null,
        couponInput: '',
        async checkPin() {
            if (!this.pinCode) return;
            const r = await fetch(`/cart/shipping-estimate?postal_code=${encodeURIComponent(this.pinCode)}&state=${encodeURIComponent(this.stateName)}`, { headers: { Accept: 'application/json' } });
            if (r.ok) this.shipQuote = await r.json();
        }
     }" class="store-container py-12 lg:py-16 space-y-10">

    <div class="border-b theme-border pb-6 flex items-end justify-between">
        <div>
            <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Your Selection</div>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold mt-1">Shopping Bag</h1>
        </div>
        <a href="{{ route('shop') }}" class="text-xs uppercase tracking-widest hover:underline">Continue Shopping →</a>
    </div>

    <template x-if="!$store.commerce.cart.items || $store.commerce.cart.items.length === 0">
        <div class="p-16 border theme-border theme-surface text-center space-y-4">
            <h2 class="font-editorial text-3xl">Your shopping bag is empty</h2>
            <p class="text-sm theme-muted">Discover handcrafted luggage, briefcases, and everyday leather companions.</p>
            <a href="{{ route('shop') }}" class="btn-luxury-primary">Explore Collection</a>
        </div>
    </template>

    <div x-show="$store.commerce.cart.items && $store.commerce.cart.items.length > 0" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Items Table -->
        <div class="lg:col-span-8 divide-y theme-border border-t theme-border">
            <template x-for="item in $store.commerce.cart.items" :key="item.id">
                <div class="py-6 flex gap-5 items-center">
                    <a :href="item.url" class="w-24 h-28 shrink-0 bg-[var(--color-surface-alt)] overflow-hidden">
                        <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0 space-y-1">
                        <a :href="item.url" class="font-editorial text-xl font-semibold hover:underline block truncate" x-text="item.name"></a>
                        <div x-show="item.variant_name" class="text-xs theme-muted" x-text="item.variant_name"></div>
                        <div class="text-xs font-mono theme-muted" x-text="'SKU: ' + item.sku"></div>
                        <div class="text-sm font-semibold pt-1" x-text="item.formatted_unit_price"></div>
                    </div>
                    <div class="flex flex-col items-end gap-3">
                        <div class="inline-flex items-center border theme-border text-xs">
                            <button @click="$store.commerce.updateItem(item.id, item.quantity - 1)" class="px-3 py-1.5 cursor-pointer">−</button>
                            <span class="px-3.5 py-1.5 font-semibold" x-text="item.quantity"></span>
                            <button @click="$store.commerce.updateItem(item.id, item.quantity + 1)" class="px-3 py-1.5 cursor-pointer">+</button>
                        </div>
                        <div class="font-semibold text-sm" x-text="item.formatted_line_total"></div>
                        <button @click="$store.commerce.removeItem(item.id)" class="text-xs theme-muted hover:text-rose-600 underline cursor-pointer">Remove</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Summary & PIN Shipping Calculator -->
        <div class="lg:col-span-4 space-y-6">
            <div class="p-6 border theme-border theme-surface space-y-5">
                <h2 class="font-editorial text-2xl font-semibold">Order Summary</h2>

                <!-- Coupon -->
                <div class="flex gap-2">
                    <input x-model="couponInput" type="text" placeholder="Privilege / Coupon Code" class="flex-1 border theme-border bg-transparent px-3 py-2 text-xs uppercase">
                    <button @click="$store.commerce.applyCoupon(couponInput); couponInput=''" class="px-4 py-2 border theme-border text-xs uppercase font-semibold cursor-pointer">Apply</button>
                </div>

                <!-- PIN Code Serviceability Estimator -->
                <div class="pt-3 border-t theme-border space-y-2 text-xs">
                    <div class="font-semibold uppercase tracking-wider">Delivery & PIN Estimator</div>
                    <div class="flex gap-2">
                        <input x-model="pinCode" type="text" placeholder="Enter PIN Code (e.g. 380009)" class="flex-1 border theme-border bg-transparent px-3 py-2">
                        <button type="button" @click="checkPin()" class="px-3.5 py-2 border theme-border font-semibold cursor-pointer">Check</button>
                    </div>
                    <template x-if="shipQuote">
                        <div class="pt-1 space-y-1">
                            <template x-if="!shipQuote.serviceable">
                                <p class="text-rose-600" x-text="shipQuote.message"></p>
                            </template>
                            <template x-for="r in (shipQuote.rates || [])" :key="r.code">
                                <div class="flex justify-between">
                                    <span x-text="r.name + ' (' + r.eta + ')'"></span>
                                    <strong x-text="r.formatted_cost"></strong>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="space-y-2 text-sm pt-3 border-t theme-border">
                    <div class="flex justify-between theme-muted"><span>Subtotal</span><span x-text="$store.commerce.cart.formatted_subtotal"></span></div>
                    <div x-show="$store.commerce.cart.discount_total > 0" class="flex justify-between text-emerald-700"><span>Privilege Discount</span><span x-text="'-' + $store.commerce.cart.formatted_discount"></span></div>
                    <div class="flex justify-between theme-muted text-xs"><span>Included / Est. GST</span><span x-text="$store.commerce.cart.formatted_tax"></span></div>
                    <div class="flex justify-between font-bold text-lg pt-3 border-t theme-border">
                        <span>Estimated Total</span>
                        <span x-text="$store.commerce.cart.formatted_total"></span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-luxury-primary w-full text-center">Proceed to Secure Checkout</a>
            </div>
        </div>
    </div>
</div>
@endsection
