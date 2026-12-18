@extends('layouts.admin')
@section('title', 'CMS, Legal Pages, Journal & Inbox')
@section('breadcrumbs')<span>CMS & Content</span>@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">CMS Pages, Policies, Journal, FAQs & Concierge Inbox</h1>
        <p class="text-sm text-slate-500">Author static & builder pages, legal compliance documents, editorial blog essays, FAQs, and customer inquiries.</p>
    </div>

    <div class="flex flex-wrap gap-2 text-xs">
        @foreach(['pages' => 'CMS & Legal Pages ('.$pages->count().')', 'blog' => 'Journal / Blog ('.$posts->count().')', 'faqs' => 'FAQs ('.$faqs->count().')', 'inbox' => 'Contact Inbox ('.$submissions->total().')'] as $tk => $tl)
            <a href="{{ route('admin.cms.index', ['tab' => $tk]) }}" class="px-4 py-2 rounded-xl font-semibold {{ $tab === $tk ? 'bg-amber-600 text-white' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800' }}">{{ $tl }}</a>
        @endforeach
    </div>

    @if($tab === 'pages')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.cms.pages.save') }}" enctype="multipart/form-data" class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                @if($editPage)<input type="hidden" name="id" value="{{ $editPage->id }}">@endif
                <h2 class="font-bold text-sm">{{ $editPage ? 'Edit Page: '.$editPage->title : 'Create CMS / Policy Page' }}</h2>
                <input type="text" name="title" value="{{ $editPage?->title }}" required placeholder="Page Title (e.g. Our Leather Heritage)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="slug" value="{{ $editPage?->slug }}" placeholder="URL Slug (auto if blank)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <div class="grid grid-cols-3 gap-2">
                    <select name="page_type" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-2">
                        @foreach(['standard', 'legal', 'landing', 'promotional'] as $pt)<option value="{{ $pt }}" @selected(($editPage?->page_type ?? 'standard') === $pt)>{{ ucfirst($pt) }}</option>@endforeach
                    </select>
                    <select name="template" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-2">
                        @foreach(['default', 'editorial', 'wide', 'builder'] as $tp)<option value="{{ $tp }}" @selected(($editPage?->template ?? 'default') === $tp)>{{ ucfirst($tp) }}</option>@endforeach
                    </select>
                    <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-2">
                        <option value="published" @selected(($editPage?->status ?? 'published') === 'published')>Published</option>
                        <option value="draft" @selected(($editPage?->status ?? '') === 'draft')>Draft</option>
                    </select>
                </div>
                <input type="text" name="excerpt" value="{{ $editPage?->excerpt }}" placeholder="Short Lead / Excerpt" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                    <div>
                        <label class="block font-semibold mb-1">Banner Image (Optional)</label>
                        <input type="file" name="featured_image_file" accept="image/*" class="w-full text-[11px]">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Embed PDF Catalogue / Policy</label>
                        <input type="file" name="attachment_pdf" accept="application/pdf,.pdf" class="w-full text-[11px]">
                    </div>
                </div>
                <textarea name="content" rows="8" placeholder="HTML / Rich Page Body..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">{{ $editPage?->content }}</textarea>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">{{ $editPage ? 'Update Page' : 'Publish Page' }}</button>
            </form>

            <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-950 uppercase text-slate-500"><tr><th class="p-3 text-left">Title</th><th class="p-3 text-left">Type</th><th class="p-3 text-left">Status</th><th class="p-3 text-right">Actions</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($pages as $pg)
                            <tr>
                                <td class="p-3 font-semibold">{{ $pg->title }}<div class="font-mono font-normal text-slate-400">/page/{{ $pg->slug }}</div></td>
                                <td class="p-3 uppercase">{{ $pg->page_type }}</td>
                                <td class="p-3">{{ $pg->status }}</td>
                                <td class="p-3 text-right space-x-2">
                                    <a href="{{ route('page.show', $pg->slug) }}" target="_blank" class="text-slate-400 hover:underline">View ↗</a>
                                    <a href="{{ route('admin.cms.index', ['tab' => 'pages', 'edit_page' => $pg->id]) }}" class="text-amber-600 font-semibold hover:underline">Edit</a>
                                    @if(!$pg->is_system)
                                        <form method="POST" action="{{ route('admin.cms.pages.destroy', $pg) }}" class="inline">@csrf @method('DELETE')<button class="text-rose-600 hover:underline">Delete</button></form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($tab === 'blog')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.cms.posts.save') }}" enctype="multipart/form-data" class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                @if($editPost)<input type="hidden" name="id" value="{{ $editPost->id }}">@endif
                <h2 class="font-bold text-sm">{{ $editPost ? 'Edit Essay' : 'Publish Journal Essay' }}</h2>
                <input type="text" name="title" value="{{ $editPost?->title }}" required placeholder="Article Headline" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="category_name" value="{{ $editPost?->category_name ?? 'Craftsmanship' }}" required placeholder="Category" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"><option value="published">Published</option><option value="draft">Draft</option></select>
                </div>
                <div class="space-y-1.5">
                    <input type="file" name="featured_image_file" accept="image/*" class="w-full text-[11px]">
                    <input type="text" name="featured_image" value="{{ $editPost?->featured_image }}" placeholder="Featured Image URL / Storage Path (or upload above)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Attach PDF Document (Optional)</label>
                    <input type="file" name="attachment_pdf" accept="application/pdf,.pdf" class="w-full text-[11px]">
                </div>
                <input type="text" name="excerpt" value="{{ $editPost?->excerpt }}" placeholder="Summary Excerpt" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <textarea name="content" rows="7" required placeholder="Article Content (HTML supported)..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">{{ $editPost?->content }}</textarea>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">Save Journal Essay</button>
            </form>
            <div class="lg:col-span-7 space-y-3">
                @foreach($posts as $post)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex justify-between items-center">
                        <div><div class="font-bold text-sm">{{ $post->title }}</div><div class="text-slate-400">{{ $post->category_name }} · {{ $post->views_count }} views</div></div>
                        <div class="space-x-2">
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-slate-400">View ↗</a>
                            <a href="{{ route('admin.cms.index', ['tab' => 'blog', 'edit_post' => $post->id]) }}" class="text-amber-600 font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.cms.posts.destroy', $post) }}" class="inline">@csrf @method('DELETE')<button class="text-rose-600">Delete</button></form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($tab === 'faqs')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.cms.faqs.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h2 class="font-bold text-sm">Add FAQ Entry</h2>
                <input type="text" name="category" value="Orders & Shipping" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="question" required placeholder="Question" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <textarea name="answer" rows="4" required placeholder="Detailed Answer" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></textarea>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Add FAQ</button>
            </form>
            <div class="lg:col-span-2 space-y-2">
                @foreach($faqs as $fq)
                    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex justify-between gap-4">
                        <div><div class="text-[10px] uppercase text-amber-600 font-semibold">{{ $fq->category }}</div><div class="font-bold">{{ $fq->question }}</div><div class="text-slate-500 mt-1">{{ $fq->answer }}</div></div>
                        <form method="POST" action="{{ route('admin.cms.faqs.destroy', $fq) }}">@csrf @method('DELETE')<button class="text-rose-600">✕</button></form>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="space-y-3 text-xs">
            @forelse($submissions as $sub)
                <form method="POST" action="{{ route('admin.cms.submissions.update', $sub) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    @csrf
                    <div class="flex flex-wrap justify-between gap-2">
                        <div><strong>{{ $sub->subject }}</strong> — {{ $sub->name }} ({{ $sub->email }}) @if($sub->order_number)· Order <code>{{ $sub->order_number }}</code>@endif</div>
                        <span class="text-slate-400">{{ $sub->created_at?->format('d M Y H:i') }}</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-300">{{ $sub->message }}</p>
                    <div class="flex flex-wrap gap-2 items-center pt-2">
                        <input type="text" name="admin_notes" value="{{ $sub->admin_notes }}" placeholder="Internal resolution notes..." class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5">
                        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5">
                            @foreach(['new', 'in_progress', 'resolved', 'archived'] as $st)<option value="{{ $st }}" @selected($sub->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>@endforeach
                        </select>
                        <button class="px-4 py-1.5 rounded-xl bg-amber-600 text-white font-semibold">Save</button>
                    </div>
                </form>
            @empty
                <p class="text-center py-10 text-slate-400">No contact inquiries yet.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
