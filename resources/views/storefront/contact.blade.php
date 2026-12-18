@extends('layouts.storefront')
@section('title', 'Contact Concierge | '.$siteSettings['store_name'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-5 space-y-6">
            <div>
                <div class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] font-semibold mb-2">Atelier & Flagship</div>
                <h1 class="text-3xl sm:text-4xl font-bold" style="font-family: var(--font-heading);">Speak With Our Leather Concierge</h1>
                <p class="mt-3 text-sm text-[var(--color-muted)] leading-relaxed">Whether inquiring about bespoke monogramming, corporate gifting, or warranty restoration, our team in Ahmedabad is delighted to assist.</p>
            </div>
            <div class="rounded-2xl bg-[var(--color-surface)] border border-[var(--color-border)] p-6 space-y-4 text-xs">
                <div><div class="font-bold uppercase tracking-wider text-[var(--color-muted)] mb-1">Flagship Address</div><div>{{ $siteSettings['business_address_line1'] }}, {{ $siteSettings['business_city'] }}, {{ $siteSettings['business_state'] }} {{ $siteSettings['business_postal_code'] }}</div></div>
                <div><div class="font-bold uppercase tracking-wider text-[var(--color-muted)] mb-1">Direct Concierge</div><div>{{ $siteSettings['support_phone'] }} · {{ $siteSettings['store_email'] }}</div></div>
                <div><div class="font-bold uppercase tracking-wider text-[var(--color-muted)] mb-1">Boutique Hours</div><div>{{ $siteSettings['store_hours'] }}</div></div>
            </div>
        </div>

        <form method="POST" action="{{ route('contact.submit') }}" class="lg:col-span-7 rounded-2xl bg-[var(--color-surface)] border border-[var(--color-border)] p-6 sm:p-8 space-y-4 text-sm">
            @csrf
            <h2 class="text-xl font-bold" style="font-family: var(--font-heading);">Send an Inquiry</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium mb-1">Full Name *</label><input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5"></div>
                <div><label class="block text-xs font-medium mb-1">Email Address *</label><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5"></div>
                <div><label class="block text-xs font-medium mb-1">Phone / WhatsApp</label><input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5"></div>
                <div><label class="block text-xs font-medium mb-1">Order Number (optional)</label><input type="text" name="order_number" value="{{ old('order_number') }}" placeholder="SBH-..." class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5 font-mono"></div>
            </div>
            <div><label class="block text-xs font-medium mb-1">Subject *</label><input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Bespoke Gifting / Order Assistance / Warranty Care" class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5"></div>
            <div><label class="block text-xs font-medium mb-1">Message *</label><textarea name="message" rows="5" required class="w-full rounded-xl border border-[var(--color-border)] bg-transparent px-3.5 py-2.5">{{ old('message') }}</textarea></div>
            <button class="px-7 py-3 rounded-xl bg-[var(--color-primary)] text-white font-semibold uppercase tracking-wider text-xs hover:opacity-95 cursor-pointer">Submit Concierge Inquiry</button>
        </form>
    </div>
</div>
@endsection
