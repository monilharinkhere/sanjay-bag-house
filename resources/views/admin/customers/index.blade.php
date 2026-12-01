@extends('layouts.admin')
@section('title', 'Customer CRM')
@section('breadcrumbs')<span>Customers</span>@endsection

@section('content')
<div x-data="{ addOpen: false }" class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Customer Directory & CRM</h1>
            <p class="text-sm text-slate-500">Manage customer groups, VIP tags, internal notes, addresses, and lifetime order history.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.customers.export') }}" class="px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold">Export CSV</a>
            <button @click="addOpen = !addOpen" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold cursor-pointer">+ Add Customer</button>
        </div>
    </div>

    <form x-cloak x-show="addOpen" method="POST" action="{{ route('admin.customers.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-amber-400 p-5 grid grid-cols-1 sm:grid-cols-5 gap-3 text-xs">
        @csrf
        <input type="text" name="name" required placeholder="Full Name" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="email" name="email" required placeholder="Email Address" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="text" name="phone" placeholder="Phone" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <input type="password" name="password" required placeholder="Initial Password" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
        <button class="rounded-xl bg-amber-600 text-white font-semibold py-2">Create Account</button>
    </form>

    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email, or phone..." class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-xs">
        <select name="group_id" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">All Customer Groups</option>
            @foreach($groups as $g)
                <option value="{{ $g->id }}" @selected(request('group_id') == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Filter</button>
    </form>

    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Customer</th>
                    <th class="px-4 py-3 text-left">Phone</th>
                    <th class="px-4 py-3 text-left">Group / Tags</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Profile</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($customers as $c)
                    <tr>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-semibold">{{ $c->name }}</div>
                            <div class="text-slate-400">{{ $c->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $c->phone ?: '—' }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-medium">{{ $c->customerGroup?->name ?? 'Standard' }}</span>
                            @foreach(($c->tags ?? []) as $t)
                                <span class="ml-1 px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-600 text-[10px]">{{ $t }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-xs capitalize">{{ $c->status }}</td>
                        <td class="px-4 py-3 text-xs text-right">
                            <a href="{{ route('admin.customers.show', $c) }}" class="text-amber-600 font-semibold hover:underline">Manage →</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-slate-400">No customers registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
