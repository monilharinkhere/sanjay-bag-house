@extends('layouts.storefront')

@php
    $visibleBlocks = collect($blocks ?? [])->filter(function (array $block) use ($previewDraft) {
        if ($previewDraft) {
            return true;
        }
        $type = $block['section']->section_type ?? '';
        $ex = $block['extra'] ?? [];
        $c = $block['content'] ?? [];

        return match ($type) {
            'featured_products', 'trending_products', 'new_arrivals', 'best_sellers', 'product_carousel', 'product_grid' => ($ex['products'] ?? collect())->isNotEmpty(),
            'category_showcase' => ($ex['categories'] ?? collect())->isNotEmpty(),
            'collection_grid' => ($ex['collections'] ?? collect())->isNotEmpty(),
            'brand_showcase' => ($ex['brands'] ?? collect())->isNotEmpty(),
            'customer_reviews' => ($ex['reviews'] ?? collect())->isNotEmpty() || !empty($c['items']),
            'testimonials' => !empty($c['items']) || ($ex['reviews'] ?? collect())->isNotEmpty(),
            'faq_accordion' => !empty($c['items']) || ($ex['faqs'] ?? collect())->isNotEmpty(),
            'custom_content' => trim((string) ($c['html'] ?? '')) !== '',
            default => true,
        };
    })->values();

    $firstSectionType = $visibleBlocks->first()['section']->section_type ?? null;
    $hasDarkHeroFirst = in_array($firstSectionType, ['hero_fullscreen', 'hero_slider', 'hero_video'], true);
@endphp

@if($hasDarkHeroFirst)
    @section('full_bleed_hero', '1')
@endif

@section('content')
@if($previewDraft)
    <div class="fixed bottom-4 left-4 z-50 rounded-full bg-amber-500 text-slate-950 text-[11px] font-bold uppercase tracking-widest py-2 px-4 shadow-xl">
        Visual Builder Draft Preview Mode
    </div>
@endif

@if($visibleBlocks->isNotEmpty())
    @foreach($visibleBlocks as $block)
        @include('storefront.partials.builder-section', ['block' => $block, 'previewDraft' => $previewDraft])
    @endforeach
@else
    <section class="store-container py-20 lg:py-28">
        <div class="rounded-[2rem] bg-[#101812] text-[#F2F1EC] border border-[#263429] p-10 sm:p-16 lg:p-20 text-center space-y-6 shadow-2xl">
            <p class="font-tech text-[11px] uppercase tracking-[0.28em] text-[#D8BE8B]">
                [ {{ strtoupper($siteSettings['store_name'] ?: 'SANJAY BAG HOUSE') }} // ATELIER EDITION ]
            </p>
            <h1 class="kinetic-display text-4xl sm:text-6xl max-w-3xl mx-auto leading-[0.95]">
                {{ $siteSettings['store_tagline'] ?: 'Architectural Leather Goods & Fine Travel Carry' }}
            </h1>
            <p class="text-sm sm:text-base text-white/75 max-w-xl mx-auto leading-relaxed">
                {{ $siteSettings['store_description'] ?: 'Our studio catalog is being curated for the upcoming season. Explore the collection archive or contact our concierge.' }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2.5 rounded-full bg-[#F2F1EC] text-[#111813] hover:bg-white px-7 py-3.5 text-xs font-bold uppercase tracking-[0.16em] transition">
                    <span>Explore Catalog</span>
                    <span>↗</span>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2.5 rounded-full border border-white/25 text-white hover:bg-white/10 px-6 py-3.5 text-xs font-bold uppercase tracking-[0.16em] transition">
                    <span>Contact Concierge</span>
                </a>
            </div>
        </div>
    </section>
@endif
@endsection
