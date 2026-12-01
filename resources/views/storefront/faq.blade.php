@extends('layouts.storefront')
@section('title', 'Frequently Asked Questions | '.$siteSettings['store_name'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-10">
    <div>
        <div class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] font-semibold mb-2">Client Concierge</div>
        <h1 class="text-3xl sm:text-5xl font-bold" style="font-family: var(--font-heading);">Frequently Asked Questions</h1>
        <p class="mt-3 text-sm text-[var(--color-muted)]">Everything you need to know about our full-grain leather care, insured shipping, GST invoices, and 5-year warranty.</p>
    </div>

    @forelse($faqsByCategory as $category => $items)
        <div class="space-y-3">
            <h2 class="text-lg font-bold uppercase tracking-wider text-[var(--color-accent)]">{{ $category }}</h2>
            <div class="divide-y divide-[var(--color-border)] rounded-2xl bg-[var(--color-surface)] border border-[var(--color-border)]">
                @foreach($items as $faq)
                    <details class="group p-5">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-sm list-none">
                            <span>{{ $faq->question }}</span>
                            <span class="text-[var(--color-accent)] group-open:rotate-45 transition text-lg">+</span>
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm text-[var(--color-muted)] leading-relaxed">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    @empty
        <p class="text-sm text-[var(--color-muted)]">No FAQs have been published yet.</p>
    @endforelse
</div>
@endsection
