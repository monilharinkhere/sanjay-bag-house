@extends('layouts.admin')
@section('title', 'Media Library')
@section('breadcrumbs')<span>Media Library</span>@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">Centralized Media Library</h1>
        <p class="text-sm text-slate-500">Automatic GD image resizing, compression, WebP generation, folder organization, and safe usage tracking.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Sidebar: Upload + Folders -->
    <div class="lg:col-span-3 space-y-5">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data"
              class="rounded-2xl bg-white dark:bg-slate-900 border-2 border-dashed border-amber-400/70 p-5 space-y-3">
            @csrf
            <div class="text-sm font-semibold">Upload Media Assets</div>
            <p class="text-xs text-slate-500">Drag & drop or select multiple images, videos, or PDFs (up to 20 MB each).</p>
            <input type="file" name="files[]" multiple required accept="image/*,video/mp4,video/webm,application/pdf"
                   class="w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-amber-600 file:text-white file:font-semibold">
            <select name="folder_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
                <option value="">All / Root Library</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}" @selected(request('folder_id') == $folder->id)>{{ $folder->name }}</option>
                @endforeach
            </select>
            <input type="text" name="alt_text" placeholder="Default alt text (optional)" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            <button type="submit" class="w-full py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold cursor-pointer">Upload & Optimize</button>
        </form>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 space-y-3">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Folders</div>
            <div class="space-y-1 text-sm">
                <a href="{{ route('admin.media.index') }}" class="flex justify-between px-2.5 py-1.5 rounded-lg {{ !request('folder_id') ? 'bg-amber-500/15 text-amber-600 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <span>All Assets</span>
                </a>
                @foreach($folders as $f)
                    <a href="{{ route('admin.media.index', ['folder_id' => $f->id]) }}"
                       class="flex justify-between px-2.5 py-1.5 rounded-lg {{ request('folder_id') == $f->id ? 'bg-amber-500/15 text-amber-600 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        <span>📁 {{ $f->name }}</span>
                        <span class="text-xs text-slate-400">{{ $f->files_count }}</span>
                    </a>
                @endforeach
            </div>

            <form method="POST" action="{{ route('admin.media.folders.store') }}" class="pt-3 border-t border-slate-100 dark:border-slate-800 flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="New folder..." class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5 text-xs">
                <button class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold">+</button>
            </form>
        </div>
    </div>

    <!-- Right Grid -->
    <div class="lg:col-span-9 space-y-4">
        <form method="GET" class="flex flex-wrap gap-2">
            @if(request('folder_id'))<input type="hidden" name="folder_id" value="{{ request('folder_id') }}">@endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search file name or alt text..."
                   class="flex-1 min-w-48 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
            <select name="type" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
                <option value="">All File Types</option>
                <option value="image" @selected(request('type') === 'image')>Images</option>
                <option value="video" @selected(request('type') === 'video')>Videos</option>
            </select>
            <button class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Search</button>
        </form>

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse($files as $file)
                @php $usedCount = $usageMap[$file->id] ?? 0; @endphp
                <div x-data="{ edit: false }" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col">
                    <div class="aspect-square bg-slate-100 dark:bg-slate-950 relative overflow-hidden flex items-center justify-center">
                        @if($file->file_type === 'image')
                            <img src="{{ $file->url() }}" alt="{{ $file->alt_text }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="text-xs font-mono uppercase text-slate-400">{{ $file->mime_type }}</div>
                        @endif
                        @if($file->webp_path)
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-semibold">WebP</span>
                        @endif
                        <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded bg-slate-900/80 text-white text-[10px]">{{ $usedCount }} use(s)</span>
                    </div>

                    <div class="p-3 flex-1 flex flex-col justify-between space-y-2 text-xs">
                        <div>
                            <div class="font-semibold truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</div>
                            <div class="text-[11px] text-slate-400">{{ $file->humanSize() }} @if($file->width)· {{ $file->width }}×{{ $file->height }}@endif</div>
                            <input type="text" readonly value="{{ $file->url() }}" onclick="this.select()" class="mt-1.5 w-full rounded bg-slate-50 dark:bg-slate-950 px-2 py-1 font-mono text-[10px] text-slate-500">
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-800">
                            <button type="button" @click="edit = !edit" class="text-amber-600 font-semibold hover:underline">Alt / Edit</button>
                            <form method="POST" action="{{ route('admin.media.destroy', $file) }}" onsubmit="return confirm('Delete this media file?')">
                                @csrf @method('DELETE')
                                @if($usedCount > 0)
                                    <input type="hidden" name="force" value="0">
                                @endif
                                <button class="text-rose-600 hover:underline">Delete</button>
                            </form>
                        </div>

                        <form x-cloak x-show="edit" method="POST" action="{{ route('admin.media.update', $file) }}" class="pt-2 space-y-1.5">
                            @csrf @method('PUT')
                            <input type="text" name="alt_text" value="{{ $file->alt_text }}" placeholder="Alt text" class="w-full rounded border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1 text-xs">
                            <button class="w-full py-1 rounded bg-slate-900 dark:bg-amber-600 text-white text-[11px] font-semibold">Save Alt</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-12 text-center text-sm text-slate-400">
                    No media assets uploaded yet. Use the upload panel to add product and editorial visuals.
                </div>
            @endforelse
        </div>
        <div>{{ $files->links() }}</div>
    </div>
</div>
@endsection
