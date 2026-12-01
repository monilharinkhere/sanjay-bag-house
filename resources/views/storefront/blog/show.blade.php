@extends('layouts.storefront')
@section('title', (string) (($post->meta_title ?: $post->title).' | '.$siteSettings['store_name']))
@section('meta_description', (string) ($post->meta_description ?: ($post->excerpt ?: $siteSettings['store_description'])))

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <a href="{{ route('blog.index') }}" class="text-xs uppercase tracking-widest text-[var(--color-muted)] hover:text-[var(--color-accent)]">← Back to Journal</a>
    <div class="mt-6 text-xs uppercase tracking-[0.2em] text-[var(--color-accent)] font-semibold">{{ $post->category_name }} · {{ $post->reading_time_minutes }} min read</div>
    <h1 class="text-3xl sm:text-5xl font-bold mt-2 leading-tight" style="font-family: var(--font-heading);">{{ $post->title }}</h1>
    <div class="mt-3 text-xs text-[var(--color-muted)]">Published {{ ($post->published_at ?? $post->created_at)?->format('d F Y') }} @if($post->author) · By {{ $post->author->name }} @endif</div>

    @if($post->imageUrl())
        <div class="mt-8 rounded-2xl overflow-hidden aspect-[16/9] bg-stone-100">
            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="mt-10 prose max-w-none text-sm sm:text-base leading-relaxed space-y-4">
        {!! $post->content !!}
    </div>
</article>
@endsection
