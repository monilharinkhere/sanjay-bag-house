@extends('layouts.admin')
@section('title', 'Navigation & Mega Menus')
@section('breadcrumbs')<span>Navigation</span>@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Navigation Menus & Mega Menu Builder</h1>
        <p class="text-sm text-slate-500">Manage header primary menu, mobile drawer, and multi-column footer navigation links.</p>
    </div>

    <div class="flex flex-wrap gap-2 text-xs">
        @foreach($menus as $m)
            <a href="{{ route('admin.navigation.index', ['menu' => $m->id]) }}" class="px-4 py-2 rounded-xl font-semibold {{ $activeMenu?->id === $m->id ? 'bg-amber-600 text-white' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800' }}">{{ $m->name }} ({{ $m->location }})</a>
        @endforeach
    </div>

    @if($activeMenu)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
            <form method="POST" action="{{ route('admin.navigation.items.store', $activeMenu) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                @csrf
                <h2 class="font-bold text-sm">Add Link to {{ $activeMenu->name }}</h2>
                <input type="text" name="label" required placeholder="Menu Label (e.g. Executive Briefcases)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <input type="text" name="url" required placeholder="URL (e.g. /category/briefcases or /shop)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
                <select name="parent_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <option value="">Top-Level Item</option>
                    @foreach($activeMenu->items as $root)
                        <option value="{{ $root->id }}">Child under: {{ $root->label }}</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="badge_text" placeholder="Badge (e.g. NEW)" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <input type="number" name="sort_order" value="0" placeholder="Order" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                </div>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_mega_menu" value="1"> Enable Mega-Menu Layout</label>
                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">+ Add Menu Item</button>
            </form>

            <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                <h2 class="font-bold text-sm">Menu Hierarchy</h2>
                @forelse($activeMenu->items as $item)
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 space-y-2">
                        <div class="flex justify-between items-center">
                            <div><strong>{{ $item->label }}</strong> <code class="text-slate-400 ml-1">{{ $item->url }}</code> @if($item->badge_text)<span class="px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-600 text-[10px]">{{ $item->badge_text }}</span>@endif</div>
                            <form method="POST" action="{{ route('admin.navigation.items.destroy', $item) }}">@csrf @method('DELETE')<button class="text-rose-600">Remove</button></form>
                        </div>
                        @foreach($item->allChildren as $child)
                            <div class="pl-5 flex justify-between items-center text-slate-500">
                                <span>↳ {{ $child->label }} ({{ $child->url }})</span>
                                <form method="POST" action="{{ route('admin.navigation.items.destroy', $child) }}">@csrf @method('DELETE')<button class="text-rose-500">✕</button></form>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <p class="text-slate-400 py-6 text-center">No items in this menu yet.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>
@endsection
