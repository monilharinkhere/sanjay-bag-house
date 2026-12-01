@extends('layouts.admin')
@section('title', 'Backups, Health & Maintenance')
@section('breadcrumbs')<span>System & Backups</span>@endsection

@section('content')
<div class="space-y-6 text-xs">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">Backups, System Diagnostics & Demo Data Manager</h1>
            <p class="text-sm text-slate-500">Portable JSON database backups, Hostinger health checks, cache optimization, and safe 1-click demo data reset.</p>
        </div>
        <form method="POST" action="{{ route('admin.maintenance.clear-caches') }}">
            @csrf
            <button class="px-4 py-2.5 rounded-xl bg-slate-900 dark:bg-amber-600 text-white font-semibold cursor-pointer">Flush & Optimize All Caches</button>
        </form>
    </div>

    <!-- Health Diagnostics & Demo Data Manager -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h2 class="font-bold text-sm">Environment & Server Health Check</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><div class="text-slate-400">PHP Runtime</div><div class="font-bold text-sm mt-0.5">{{ $health['php_version'] }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><div class="text-slate-400">Laravel</div><div class="font-bold text-sm mt-0.5">{{ $health['laravel_version'] }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><div class="text-slate-400">DB Driver</div><div class="font-bold text-sm mt-0.5 uppercase">{{ $health['db_driver'] }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><div class="text-slate-400">Storage Symlink</div><div class="font-bold text-sm mt-0.5 {{ $health['public_storage_linked'] ? 'text-emerald-600' : 'text-amber-600' }}">{{ $health['public_storage_linked'] ? 'Linked ✓' : 'Run storage:link' }}</div></div>
            </div>
            <div class="flex flex-wrap gap-2 pt-1">
                @foreach($health['extensions'] as $ext => $ok)
                    <span class="px-2.5 py-1 rounded-lg font-mono {{ $ok ? 'bg-emerald-500/10 text-emerald-600' : 'bg-rose-500/10 text-rose-600' }}">{{ $ext }}: {{ $ok ? 'OK' : 'MISSING' }}</span>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h2 class="font-bold text-sm">Showcase Demo Data Controls</h2>
            <p class="text-slate-500 leading-relaxed">Currently tracking <strong>{{ $health['demo_products_count'] }}</strong> demo products and <strong>{{ $health['demo_orders_count'] }}</strong> demo orders. Purging removes only flagged demo rows and keeps all real orders & settings.</p>
            <div class="flex flex-col gap-2">
                <form method="POST" action="{{ route('admin.maintenance.demo.install') }}">
                    @csrf
                    <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">Install / Restore Luxury Demo Catalog</button>
                </form>
                <form method="POST" action="{{ route('admin.maintenance.demo.purge') }}" onsubmit="return confirm('Remove all flagged demo products, categories, coupons, and demo orders?')">
                    @csrf
                    <button class="w-full py-2.5 rounded-xl border border-rose-300 text-rose-600 font-semibold hover:bg-rose-50 dark:hover:bg-rose-950/30 cursor-pointer">Purge Demo Data Only (Go-Live Clean)</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Portable Database Backups -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-bold text-sm">Database Snapshot Backups</h2>
                <p class="text-slate-400">Zero-dependency portable JSON snapshots with SHA-256 integrity verification (compatible with Hostinger shared hosting).</p>
            </div>
            <form method="POST" action="{{ route('admin.maintenance.backups.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="notes" placeholder="Backup label (e.g. Pre-Festive Sale)" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                <button class="px-4 py-2 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">+ Create Backup</button>
            </form>
        </div>

        <table class="w-full">
            <thead class="bg-slate-50 dark:bg-slate-950 uppercase text-slate-500"><tr><th class="p-3 text-left">Archive</th><th class="p-3 text-left">Tables / Rows</th><th class="p-3 text-right">Size</th><th class="p-3 text-left">Created</th><th class="p-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($backups as $bk)
                    <tr>
                        <td class="p-3 font-mono font-semibold">{{ $bk->file_name }}<div class="font-sans font-normal text-slate-400">{{ $bk->notes }}</div></td>
                        <td class="p-3">{{ $bk->tables_count }} tables · {{ number_format($bk->rows_count) }} rows</td>
                        <td class="p-3 text-right">{{ number_format($bk->size_bytes / 1024, 1) }} KB</td>
                        <td class="p-3 text-slate-400">{{ $bk->created_at?->format('d M Y, H:i') }}</td>
                        <td class="p-3 text-right space-x-3">
                            <a href="{{ route('admin.maintenance.backups.download', $bk) }}" class="text-amber-600 font-semibold hover:underline">Download</a>
                            <form method="POST" action="{{ route('admin.maintenance.backups.destroy', $bk) }}" class="inline">@csrf @method('DELETE')<button class="text-rose-600 hover:underline">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">No backups created yet. Click "+ Create Backup" above to generate an instant snapshot.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Application Log Tail -->
    <div class="rounded-2xl bg-slate-950 text-slate-200 p-5 space-y-2">
        <div class="font-bold text-amber-400 uppercase tracking-wider text-[11px]">Recent Application Log Tail (storage/logs/laravel.log)</div>
        <pre class="text-[11px] font-mono overflow-x-auto max-h-60 leading-relaxed">{{ $logTail }}</pre>
    </div>
</div>
@endsection
