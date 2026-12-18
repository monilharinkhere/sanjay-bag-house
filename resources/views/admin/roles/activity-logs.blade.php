@extends('layouts.admin')
@section('title', 'Administrative Activity Logs')
@section('breadcrumbs')
    <a href="{{ route('admin.roles.index') }}" class="hover:text-amber-600">Roles & Security</a>
    <span>/</span><span>Audit Logs</span>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Administrative Audit Trail</h1>
        <p class="text-sm text-slate-500">Immutable record of administrative operations, security changes, and catalog/order updates.</p>
    </div>
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search action or description..."
               class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
        <select name="module" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All Modules</option>
            @foreach($modules as $m)
                <option value="{{ $m }}" @selected(request('module') === $m)>{{ ucfirst($m) }}</option>
            @endforeach
        </select>
        <button class="px-3.5 py-2 rounded-lg bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Filter</button>
    </form>
</div>

<div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Timestamp</th>
                    <th class="px-4 py-3 text-left">Administrator</th>
                    <th class="px-4 py-3 text-left">Module / Action</th>
                    <th class="px-4 py-3 text-left">Description</th>
                    <th class="px-4 py-3 text-left">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                        <td class="px-4 py-3 text-xs font-medium">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono">{{ $log->action }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $log->description }}</td>
                        <td class="px-4 py-3 text-xs font-mono text-slate-400">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">No activity logs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100 dark:border-slate-800">{{ $logs->links() }}</div>
</div>
@endsection
