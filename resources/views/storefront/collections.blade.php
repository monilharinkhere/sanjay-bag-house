@extends('layouts.storefront')
@section('meta_title', 'Curated Collections — '.$siteSettings['store_name'])

@section('content')
<div class="store-container py-14 lg:py-20 space-y-10">
    <div class="max-w-2xl space-y-3">
        <div class="text-xs uppercase tracking-[0.2em] theme-accent font-semibold">Capsules & Editions</div>
        <h1 class="font-editorial text-4xl sm:text-5xl font-semibold">Curated Collections</h1>
        <p class="text-sm sm:text-base theme-muted">Hand-selected travel systems, executive carry, and seasonal releases.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($collections as $col)
            <a href="{{ route('collection.show', $col->slug) }}" class="group p-8 border theme-border theme-surface hover:shadow-xl transition min-h-64 flex flex-col justify-between">
                <span class="text-[10px] uppercase tracking-[0.2em] theme-accent font-bold">{{ $col->type === 'automatic' ? 'Dynamic Edition' : 'Atelier Capsule' }}</span>
                <div class="space-y-2">
                    <h2 class="font-editorial text-3xl font-semibold group-hover:opacity-80">{{ $col->name }}</h2>
                    <p class="text-xs theme-muted leading-relaxed">{{ $col->description }}</p>
                    <span class="inline-block pt-2 text-xs uppercase tracking-widest font-semibold">Explore Capsule →</span>
                </div>
            </a>
        @empty
            <div class="col-span-3 p-12 border theme-border text-center text-sm theme-muted">Collections created in Admin → Categories & Collections will appear here.</div>
        @endforelse
    </div>
</div>
@endsection
