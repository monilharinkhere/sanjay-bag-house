@extends('layouts.admin')
@section('title', 'Visual Website Builder')
@section('breadcrumbs')<span>Visual Website Builder</span>@endsection

@section('content')
@php
    $activeSecId = (int) request('active_section', $sections->first()?->id);
    $activeSection = $sections->firstWhere('id', $activeSecId) ?? $sections->first();
@endphp

<div x-data="{
        libraryOpen: false,
        historyOpen: false,
        viewport: 'desktop',
        initSortable() {
            if (!window.Sortable || !this.$refs.sectionList) return;
            window.Sortable.create(this.$refs.sectionList, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: async () => {
                    const ids = Array.from(this.$refs.sectionList.querySelectorAll('[data-id]')).map(el => Number(el.dataset.id));
                    await fetch('{{ route('admin.builder.reorder') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify({ ordered_ids: ids })
                    });
                    if (this.$refs.previewFrame) this.$refs.previewFrame.contentWindow.location.reload();
                }
            });
        }
     }"
     x-init="initSortable()"
     class="space-y-5">

    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <h1 class="text-lg font-bold">Visual Builder</h1>
            <form method="GET" class="flex items-center gap-2">
                <select name="page" onchange="this.form.submit()" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs font-semibold">
                    <option value="home" @selected($pageKey === 'home')>Homepage ( / )</option>
                    <option value="about" @selected($pageKey === 'about')>Brand Story Landing</option>
                    <option value="campaign" @selected($pageKey === 'campaign')>Seasonal Campaign Landing</option>
                </select>
            </form>
            <button @click="libraryOpen = true" class="px-3.5 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold cursor-pointer">+ Add Section ({{ count($catalog) }} Types)</button>
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl text-xs">
            <button @click="viewport = 'desktop'" :class="viewport==='desktop' ? 'bg-white dark:bg-slate-900 shadow-xs font-semibold' : ''" class="px-3 py-1 rounded-lg cursor-pointer">Desktop</button>
            <button @click="viewport = 'tablet'" :class="viewport==='tablet' ? 'bg-white dark:bg-slate-900 shadow-xs font-semibold' : ''" class="px-3 py-1 rounded-lg cursor-pointer">Tablet</button>
            <button @click="viewport = 'mobile'" :class="viewport==='mobile' ? 'bg-white dark:bg-slate-900 shadow-xs font-semibold' : ''" class="px-3 py-1 rounded-lg cursor-pointer">Mobile</button>
        </div>

        <div class="flex items-center gap-2">
            <button @click="historyOpen = !historyOpen" class="px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold cursor-pointer">
                Revisions ({{ $revisions->count() }}) & Templates
            </button>
            <form method="POST" action="{{ route('admin.builder.publish') }}">
                @csrf
                <input type="hidden" name="page_key" value="{{ $pageKey }}">
                <button class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold cursor-pointer">Publish Layout Live</button>
            </form>
        </div>
    </div>

    <div x-cloak x-show="historyOpen" class="grid grid-cols-1 lg:grid-cols-2 gap-4 rounded-2xl bg-white dark:bg-slate-900 border border-amber-400 p-5">
        <div>
            <h3 class="font-semibold text-sm mb-2">Revision History & Instant Rollback</h3>
            <div class="space-y-2 max-h-44 overflow-y-auto">
                @forelse($revisions as $rev)
                    <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 dark:bg-slate-950">
                        <div>
                            <span class="font-semibold">#{{ $rev->id }} {{ $rev->label }}</span>
                            <span class="text-slate-400 ml-2">{{ $rev->created_at?->diffForHumans() }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.builder.rollback', $rev) }}">
                            @csrf
                            <button class="text-amber-600 font-semibold hover:underline cursor-pointer">Rollback</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Publish your first layout snapshot to enable version rollback.</p>
                @endforelse
            </div>
        </div>
        <div>
            <h3 class="font-semibold text-sm mb-2">Reusable Layout Templates</h3>
            <form method="POST" action="{{ route('admin.builder.templates.save') }}" class="flex gap-2 mb-3">
                @csrf
                <input type="hidden" name="page_key" value="{{ $pageKey }}">
                <input type="text" name="name" placeholder="Template name (e.g. Festive Luxury Home)" required class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
                <button class="px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Save Template</button>
            </form>
            <div class="space-y-1.5 max-h-28 overflow-y-auto">
                @foreach($templates as $tpl)
                    <div class="flex items-center justify-between text-xs p-2 rounded-lg bg-slate-50 dark:bg-slate-950">
                        <span class="font-medium">{{ $tpl->name }} ({{ count($tpl->content['sections'] ?? []) }} sections)</span>
                        <form method="POST" action="{{ route('admin.builder.templates.apply', $tpl) }}">
                            @csrf
                            <input type="hidden" name="page_key" value="{{ $pageKey }}">
                            <button class="text-amber-600 font-semibold hover:underline cursor-pointer">Apply</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <div class="xl:col-span-3 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 space-y-2">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Page Sections ({{ $sections->count() }})</span>
                <span class="text-[10px] text-slate-400">Drag ⠿ to reorder</span>
            </div>

            <div x-ref="sectionList" class="space-y-2">
                @foreach($sections as $sec)
                    <div data-id="{{ $sec->id }}"
                         class="p-2.5 rounded-xl border {{ $activeSection?->id === $sec->id ? 'border-amber-500 bg-amber-500/5' : 'border-slate-200 dark:border-slate-800' }} flex items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="drag-handle cursor-grab text-slate-400 select-none">⠿</span>
                            <a href="{{ route('admin.builder.index', ['page' => $pageKey, 'active_section' => $sec->id]) }}"
                               class="truncate font-semibold {{ !$sec->is_enabled ? 'line-through opacity-50' : '' }}">
                                {{ $sec->title ?: ($catalog[$sec->section_type]['label'] ?? $sec->section_type) }}
                            </a>
                            @if($sec->status === 'draft')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0" title="Unpublished draft"></span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <form method="POST" action="{{ route('admin.builder.toggle', $sec) }}">@csrf
                                <button title="Show/Hide" class="px-1.5 py-0.5 rounded hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">{{ $sec->is_enabled ? '👁' : '🚫' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.builder.duplicate', $sec) }}">@csrf
                                <button title="Duplicate" class="px-1.5 py-0.5 rounded hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">⧉</button>
                            </form>
                            <form method="POST" action="{{ route('admin.builder.destroy', $sec) }}" onsubmit="return confirm('Remove section?')">
                                @csrf @method('DELETE')
                                <button title="Delete" class="px-1.5 py-0.5 rounded text-rose-500 hover:bg-rose-50 cursor-pointer">✕</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="xl:col-span-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            @if($activeSection)
                @php
                    $secDef = $catalog[$activeSection->section_type] ?? ['label' => $activeSection->section_type, 'variants' => ['default' => 'Default']];
                    $dc = $activeSection->content ?? [];
                    $ds = $activeSection->design ?? [];
                    $repeaterData = $dc['slides'] ?? $dc['tiles'] ?? $dc['clients'] ?? $dc['items'] ?? null;
                @endphp
                <form method="POST" action="{{ route('admin.builder.update', $activeSection) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf @method('PUT')
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-amber-600 font-bold">{{ $activeSection->section_type }}</span>
                            <h2 class="font-bold text-sm">{{ $secDef['label'] }}</h2>
                        </div>
                        <div class="flex gap-1.5">
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 font-semibold cursor-pointer">Save Draft</button>
                            <button type="submit" name="publish_immediately" value="1" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white font-semibold cursor-pointer">Save & Publish</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium mb-1">Admin Label</label>
                            <input type="text" name="title" value="{{ $activeSection->title }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Layout Variant</label>
                            <select name="layout_variant" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                @foreach($secDef['variants'] as $vk => $vl)
                                    <option value="{{ $vk }}" @selected($activeSection->layout_variant === $vk)>{{ $vl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="space-y-3 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <div class="font-bold uppercase tracking-wider text-[10px] text-slate-400">Section Content</div>
                        @foreach(['eyebrow' => 'Eyebrow / Kicker', 'title' => 'Headline', 'subtitle' => 'Subtitle', 'badge' => 'Promo Badge', 'discount_badge' => 'Discount Pill', 'signature' => 'Signature', 'handle' => 'Social Handle'] as $fk => $fl)
                            @if(array_key_exists($fk, $dc))
                                <div>
                                    <label class="block font-medium mb-1">{{ $fl }}</label>
                                    <input type="text" name="content[{{ $fk }}]" value="{{ $dc[$fk] }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                </div>
                            @endif
                        @endforeach

                        @if(array_key_exists('body', $dc))
                            <div>
                                <label class="block font-medium mb-1">Editorial Body Copy</label>
                                <textarea name="content[body]" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">{{ $dc['body'] }}</textarea>
                            </div>
                        @endif

                        @if(array_key_exists('html', $dc))
                            <div>
                                <label class="block font-medium mb-1">Custom HTML Content</label>
                                <textarea name="content[html]" rows="4" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5 font-mono">{{ $dc['html'] }}</textarea>
                            </div>
                        @endif

                        @foreach(['image_url' => 'Featured Image URL', 'video_url' => 'Video MP4 URL', 'ends_at' => 'Countdown End ISO Date'] as $mk => $ml)
                            @if(array_key_exists($mk, $dc))
                                <div class="space-y-1">
                                    <label class="block font-medium">{{ $ml }}</label>
                                    @if($mk === 'image_url')
                                        <input type="file" name="image_file" accept="image/*" class="w-full text-[11px]">
                                    @elseif($mk === 'video_url')
                                        <input type="file" name="video_file" accept="video/mp4,video/webm" class="w-full text-[11px]">
                                    @endif
                                    <input type="text" name="content[{{ $mk }}]" value="{{ $dc[$mk] }}" placeholder="/storage/..." class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                </div>
                            @endif
                        @endforeach

                        @if(array_key_exists('cta_text', $dc))
                            <div class="grid grid-cols-2 gap-2">
                                <div><label class="block font-medium mb-1">Primary Button</label><input type="text" name="content[cta_text]" value="{{ $dc['cta_text'] }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5"></div>
                                <div><label class="block font-medium mb-1">Button URL</label><input type="text" name="content[cta_url]" value="{{ $dc['cta_url'] ?? '/shop' }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5"></div>
                            </div>
                        @endif

                        @if(array_key_exists('limit', $dc))
                            <div class="grid grid-cols-2 gap-2">
                                <div><label class="block font-medium mb-1">Item Count Limit</label><input type="number" min="1" max="16" name="content[limit]" value="{{ $dc['limit'] }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5"></div>
                                @if(array_key_exists('category_id', $dc))
                                    <div>
                                        <label class="block font-medium mb-1">Filter Category</label>
                                        <select name="content[category_id]" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                            <option value="">All Categories</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" @selected(($dc['category_id'] ?? null) == $cat->id)>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($repeaterData !== null)
                            <div>
                                <label class="block font-medium mb-1">Structured Cards / Slides / Tiles (JSON)</label>
                                <textarea name="items_json" rows="6" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 p-2 font-mono text-[11px]">{{ json_encode($repeaterData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</textarea>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <div class="font-bold uppercase tracking-wider text-[10px] text-slate-400">Spacing, Colors & Responsive Visibility</div>
                        <div class="grid grid-cols-2 gap-2">
                            <div><label class="block mb-1">Background Override</label><input type="text" name="style[bg_color]" value="{{ $ds['bg_color'] ?? '' }}" placeholder="#0f172a or blank" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5"></div>
                            <div><label class="block mb-1">Text Color Override</label><input type="text" name="style[text_color]" value="{{ $ds['text_color'] ?? '' }}" placeholder="#f8fafc or blank" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5"></div>
                            <div>
                                <label class="block mb-1">Vertical Padding</label>
                                <select name="style[padding_y]" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                    @foreach(['py-8 lg:py-12' => 'Compact', 'py-14 lg:py-20' => 'Balanced', 'py-16 lg:py-24' => 'Luxury Spacious', 'py-24 lg:py-32' => 'Editorial Grand'] as $pk => $pl)
                                        <option value="{{ $pk }}" @selected(($ds['padding_y'] ?? '') === $pk)>{{ $pl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1">Animation</label>
                                <select name="style[animation]" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                                    @foreach(['none' => 'None', 'fade-up' => 'Fade Up', 'zoom-soft' => 'Soft Scale'] as $ak => $al)
                                        <option value="{{ $ak }}" @selected(($ds['animation'] ?? 'fade-up') === $ak)>{{ $al }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-1">
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_visible" value="1" @checked($activeSection->is_enabled)> Visible</label>
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="visible_desktop" value="1" @checked($ds['visible_desktop'] ?? true)> Desktop</label>
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="visible_tablet" value="1" @checked($ds['visible_tablet'] ?? true)> Tablet</label>
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="visible_mobile" value="1" @checked($ds['visible_mobile'] ?? true)> Mobile</label>
                        </div>
                    </div>
                </form>
            @else
                <p class="text-sm text-slate-400 py-8 text-center">Click "+ Add Section" to add your first block.</p>
            @endif
        </div>

        <div class="xl:col-span-5 rounded-2xl bg-slate-200/70 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 p-3 flex justify-center overflow-hidden">
            <iframe x-ref="previewFrame"
                    src="{{ url('/?builder_preview=draft&builder_page='.$pageKey) }}"
                    :class="viewport === 'mobile' ? 'w-[375px]' : (viewport === 'tablet' ? 'w-[768px]' : 'w-full')"
                    class="h-[740px] bg-white rounded-xl shadow-lg border border-slate-300 dark:border-slate-800 transition-all duration-300"></iframe>
        </div>
    </div>

    <div x-cloak x-show="libraryOpen" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4" @click.self="libraryOpen = false">
        <div class="w-full max-w-4xl max-h-[85vh] overflow-y-auto rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold">Add Storefront Section ({{ count($catalog) }} Built-In Types)</h2>
                    <p class="text-xs text-slate-500">Every section supports custom variants, colors, spacing, and mobile/desktop visibility.</p>
                </div>
                <button @click="libraryOpen = false" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">✕</button>
            </div>

            @foreach(collect($catalog)->groupBy('group') as $groupName => $groupItems)
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-600 mb-2.5">{{ $groupName }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($groupItems as $typeKey => $def)
                            <form method="POST" action="{{ route('admin.builder.add') }}">
                                @csrf
                                <input type="hidden" name="page_key" value="{{ $pageKey }}">
                                <input type="hidden" name="section_type" value="{{ $typeKey }}">
                                <button type="submit" class="w-full text-left p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-amber-500 hover:bg-amber-500/5 transition cursor-pointer">
                                    <div class="font-semibold text-xs">{{ $def['label'] }}</div>
                                    <div class="text-[11px] text-slate-400 mt-1">{{ count($def['variants']) }} layout variants</div>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
