@extends('layouts.admin')
@section('title', 'SEO, Sitemap & Redirects')
@section('breadcrumbs')<span>SEO</span>@endsection

@section('content')
<div class="space-y-6 text-xs">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">SEO Suite, XML Sitemap, Robots.txt & Redirects</h1>
            <p class="text-sm text-slate-500">Global search metadata defaults, automated XML sitemap, custom crawler directives, and 301/302 URL redirects.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('sitemap.xml') }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-semibold">Live Sitemap.xml ↗</a>
            <a href="{{ route('robots.txt') }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-semibold">Live Robots.txt ↗</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('admin.seo.defaults') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            @csrf
            <h2 class="font-bold text-sm">Global Metadata & Robots.txt</h2>
            <div><label class="block mb-1 font-medium">Default Meta Title</label><input type="text" name="seo_default_title" value="{{ $seoSettings['seo_default_title'] ?? '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
            <div><label class="block mb-1 font-medium">Title Suffix</label><input type="text" name="seo_title_suffix" value="{{ $seoSettings['seo_title_suffix'] ?? '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
            <div><label class="block mb-1 font-medium">Default Meta Description</label><textarea name="seo_default_description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">{{ $seoSettings['seo_default_description'] ?? '' }}</textarea></div>
            <div><label class="block mb-1 font-medium">Custom Robots.txt Override (leave blank for dynamic default)</label><textarea name="robots_txt_custom" rows="4" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">{{ $seoSettings['robots_txt_custom'] ?? '' }}</textarea></div>
            <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Save SEO Defaults</button>
        </form>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h2 class="font-bold text-sm">301 / 302 URL Redirect Manager</h2>
            <form method="POST" action="{{ route('admin.seo.redirects.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                @csrf
                <input type="text" name="source_path" required placeholder="/old-bag-url" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <input type="text" name="target_url" required placeholder="/shop" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <select name="status_code" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"><option value="301">301 Permanent</option><option value="302">302 Temporary</option></select>
                <button class="rounded-xl bg-slate-900 dark:bg-amber-600 text-white font-semibold py-2">+ Add Rule</button>
            </form>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($redirects as $r)
                    <div class="py-2.5 flex justify-between items-center">
                        <div><code class="font-bold">{{ $r->source_path }}</code> → <code>{{ $r->target_url }}</code> <span class="text-slate-400">({{ $r->status_code }} · {{ $r->hits_count }} hits)</span></div>
                        <form method="POST" action="{{ route('admin.seo.redirects.destroy', $r) }}">@csrf @method('DELETE')<button class="text-rose-600">Delete</button></form>
                    </div>
                @empty
                    <p class="text-slate-400 py-6 text-center">No custom redirects configured.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
