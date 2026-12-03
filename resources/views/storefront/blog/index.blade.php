@extends('layouts.storefront')
@section('title', 'The Craftsmanship Journal | '.$siteSettings['store_name'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="max-w-2xl mb-10">
        <div class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] font-semibold mb-2">Editorial Journal</div>
        <h1 class="text-3xl sm:text-5xl font-bold" style="font-family: var(--font-heading);">Notes from the Leather Atelier</h1>
        <p class="mt-3 text-sm text-[var(--color-muted)]">Stories on full-grain vegetable tanning, cabin travel rituals, and lifetime leather care.</p>
    </div>

    @if($categories->count() > 1)
        <div class="flex flex-wrap gap-2 mb-8 text-xs">
            <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-full border {{ $category === '' ? 'bg-[var(--color-primary)] text-white border-transparent' : 'border-[var(--color-border)]' }}">All Stories</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}" class="px-4 py-2 rounded-full border {{ $category === $cat ? 'bg-[var(--color-primary)] text-white border-transparent' : 'border-[var(--color-border)]' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($posts as $post)
            <article class="group rounded-2xl overflow-hidden bg-[var(--color-surface)] border border-[var(--color-border)] flex flex-col">
                @if($post->imageUrl())
                    <a href="{{ route('blog.show', $post->slug) }}" class="aspect-[16/10] overflow-hidden bg-stone-100 block">
                        <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </a>
                @endif
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-[11px] uppercase tracking-widest text-[var(--color-accent)] font-semibold">{{ $post->category_name }} · {{ $post->reading_time_minutes }} min read</div>
                        <h2 class="text-xl font-bold mt-2 group-hover:text-[var(--color-accent)] transition" style="font-family: var(--font-heading);">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        <p class="text-xs text-[var(--color-muted)] mt-2 line-clamp-3 leading-relaxed">{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[var(--color-border)] flex justify-between items-center text-xs">
                        <span class="text-[var(--color-muted)]">{{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}</span>
                        <a href="{{ route('blog.show', $post->slug) }}" class="font-semibold text-[var(--color-accent)]">Read Essay →</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 py-16 text-center text-sm text-[var(--color-muted)]">Journal essays are being prepared by our editorial desk.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $posts->links() }}</div>
</div>
@endsection
