@extends('layouts.storefront')
@section('title', (string) (($page->meta_title ?: $page->title).' | '.$siteSettings['store_name']))
@section('meta_description', (string) ($page->meta_description ?: ($page->excerpt ?: $siteSettings['store_description'])))

@section('content')
@if($page->template === 'builder' && $sections->isNotEmpty())
    @foreach($sections as $section)
        @include('storefront.partials.builder-section', ['section' => $section])
    @endforeach
@else
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] font-semibold mb-3">{{ ucfirst($page->page_type) }}</div>
        <h1 class="text-3xl sm:text-5xl font-bold leading-tight" style="font-family: var(--font-heading);">{{ $page->title }}</h1>
        @if($page->excerpt)
            <p class="mt-4 text-base sm:text-lg text-[var(--color-muted)] leading-relaxed">{{ $page->excerpt }}</p>
        @endif
        <div class="mt-10 pt-8 border-t border-[var(--color-border)] prose max-w-none text-sm sm:text-base leading-relaxed space-y-4">
            {!! $page->content !!}
        </div>
    </section>
@endif
@endsection
