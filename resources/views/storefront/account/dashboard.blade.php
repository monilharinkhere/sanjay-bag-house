@extends('layouts.storefront')
@section('meta_title', 'My Account — '.$siteSettings['store_name'])

@section('content')
<div x-data="{ tab: 'orders' }" class="store-container py-12 lg:py-16 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b theme-border pb-6">
        <div>
            <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Private Client Portal</div>
            <h1 class="font-editorial text-4xl font-semibold mt-1">Welcome, {{ $user->name }}</h1>
            <p class="text-xs theme-muted mt-1">{{ $user->email }} @if($user->phone) · {{ $user->phone }} @endif</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-luxury-outline !py-2.5 !px-4 !text-xs">Sign Out</button>
        </form>
    </div>

    <div class="flex flex-wrap gap-3 border-b theme-border pb-3 text-xs uppercase tracking-widest font-semibold">
        <button @click="tab = 'orders'" :class="tab==='orders' ? 'theme-accent underline underline-offset-8' : 'theme-muted'" class="cursor-pointer">Order History ({{ $orders->count() }})</button>
        <button @click="tab = 'addresses'" :class="tab==='addresses' ? 'theme-accent underline underline-offset-8' : 'theme-muted'" class="cursor-pointer">Saved Addresses ({{ $addresses->count() }})</button>
        <button @click="tab = 'wishlist'" :class="tab==='wishlist' ? 'theme-accent underline underline-offset-8' : 'theme-muted'" class="cursor-pointer">Wishlist ({{ $wishlist->count() }})</button>
        <button @click="tab = 'profile'" :class="tab==='profile' ? 'theme-accent underline underline-offset-8' : 'theme-muted'" class="cursor-pointer">Profile & Security</button>
    </div>

    <!-- Orders Tab -->
    <div x-show="tab === 'orders'" class="space-y-4">
        @forelse($orders as $o)
            <div class="p-6 border theme-border theme-surface flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="font-semibold text-sm">{{ $o->order_number }}</div>
                    <div class="text-xs theme-muted">Placed {{ $o->created_at?->format('d M Y') }} · Payment: {{ strtoupper($o->payment_method_code) }} ({{ $o->payment_status }})</div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 text-[11px] uppercase tracking-wider border theme-border font-semibold">{{ str_replace('_', ' ', $o->status) }}</span>
                    <span class="font-semibold text-sm">@money((float) $o->grand_total)</span>
                    <a href="{{ route('account.orders.show', $o->order_number) }}" class="btn-luxury-outline !py-2 !px-3.5 !text-[11px]">View / Invoice</a>
                </div>
            </div>
        @empty
            <div class="p-12 border theme-border theme-surface text-center text-sm theme-muted">You haven't placed an order yet.</div>
        @endforelse
    </div>

    <!-- Addresses Tab -->
    <div x-cloak x-show="tab === 'addresses'" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <form method="POST" action="{{ route('account.addresses.store') }}" class="lg:col-span-5 p-6 border theme-border theme-surface space-y-3 text-xs">
            @csrf
            <h3 class="font-editorial text-2xl font-semibold mb-2">Add Delivery Address</h3>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="label" placeholder="Label (Home / Office)" class="border theme-border bg-transparent px-3 py-2">
                <input type="text" name="recipient_name" value="{{ $user->name }}" required placeholder="Recipient Name" class="border theme-border bg-transparent px-3 py-2">
            </div>
            <input type="text" name="phone" value="{{ $user->phone }}" required placeholder="Phone Number" class="w-full border theme-border bg-transparent px-3 py-2">
            <input type="text" name="line1" required placeholder="Street Address / Building" class="w-full border theme-border bg-transparent px-3 py-2">
            <div class="grid grid-cols-3 gap-2">
                <input type="text" name="city" required placeholder="City" class="border theme-border bg-transparent px-3 py-2">
                <input type="text" name="state" required placeholder="State" class="border theme-border bg-transparent px-3 py-2">
                <input type="text" name="postal_code" required placeholder="PIN Code" class="border theme-border bg-transparent px-3 py-2">
            </div>
            <label class="flex items-center gap-2 pt-1"><input type="checkbox" name="is_default_shipping" value="1" checked> Set as default delivery address</label>
            <button class="btn-luxury-primary w-full">Save Address</button>
        </form>

        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($addresses as $addr)
                <div class="p-5 border theme-border theme-surface flex flex-col justify-between gap-4 text-xs">
                    <div class="space-y-1">
                        <div class="flex justify-between">
                            <span class="font-bold uppercase tracking-wider">{{ $addr->label ?: 'Address' }}</span>
                            @if($addr->is_default_shipping)<span class="text-emerald-700 font-semibold">Default</span>@endif
                        </div>
                        <div class="font-medium">{{ $addr->recipient_name }} · {{ $addr->phone }}</div>
                        <div class="theme-muted">{{ $addr->line1 }}, {{ $addr->city }}, {{ $addr->state }} {{ $addr->postal_code }}</div>
                    </div>
                    <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Wishlist Tab -->
    <div x-cloak x-show="tab === 'wishlist'" class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($wishlist as $w)
            @if($w->product)
                @include('storefront.partials.product-card', ['product' => $w->product])
            @endif
        @endforeach
    </div>

    <!-- Profile Tab -->
    <div x-cloak x-show="tab === 'profile'" class="max-w-lg">
        <form method="POST" action="{{ route('account.profile.update') }}" class="p-6 border theme-border theme-surface space-y-4 text-xs">
            @csrf
            <h3 class="font-editorial text-2xl font-semibold">Account Details & Password</h3>
            <div><label class="block mb-1 font-semibold">Full Name</label><input type="text" name="name" value="{{ $user->name }}" required class="w-full border theme-border bg-transparent px-3 py-2.5"></div>
            <div><label class="block mb-1 font-semibold">Phone</label><input type="text" name="phone" value="{{ $user->phone }}" class="w-full border theme-border bg-transparent px-3 py-2.5"></div>
            <div><label class="block mb-1 font-semibold">New Password (leave blank to keep current)</label><input type="password" name="password" class="w-full border theme-border bg-transparent px-3 py-2.5"></div>
            <div><label class="block mb-1 font-semibold">Confirm New Password</label><input type="password" name="password_confirmation" class="w-full border theme-border bg-transparent px-3 py-2.5"></div>
            <button class="btn-luxury-primary w-full">Save Profile</button>
        </form>
    </div>
</div>
@endsection
