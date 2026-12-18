@extends('layouts.admin')
@section('title', 'Roles, Permissions & Staff')
@section('breadcrumbs')<span>Roles & Access Control</span>@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">Roles, Permissions & Administrators</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Configure granular module-level RBAC, staff accounts, 2FA security, and audit trails.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.security.2fa') }}" class="px-3.5 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">My 2FA Security</a>
        <a href="{{ route('admin.activity-logs') }}" class="px-3.5 py-2 rounded-lg bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold">View Activity Logs</a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Roles & Permissions Matrix -->
    <div class="xl:col-span-2 space-y-6">
        @foreach($roles as $role)
            <div x-data="{ open: false }" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-semibold text-base">{{ $role->name }}</h2>
                            @if($role->is_system)
                                <span class="px-2 py-0.5 text-[10px] uppercase font-semibold rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400">System Role</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $role->description }}</p>
                        <div class="text-xs text-slate-400 mt-2">{{ $role->users_count }} assigned staff · {{ $role->slug === 'super-admin' ? 'All' : $role->permissions_count }} permissions</div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($role->slug !== 'super-admin')
                            <button type="button" @click="open = !open" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs font-semibold">
                                <span x-text="open ? 'Hide Matrix' : 'Configure Permissions'"></span>
                            </button>
                        @endif
                        @if(!$role->is_system)
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this custom role?')">
                                @csrf @method('DELETE')
                                <button class="px-2.5 py-1.5 rounded-lg text-xs text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($role->slug !== 'super-admin')
                <form x-cloak x-show="open" method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-5 pt-5 border-t border-slate-200 dark:border-slate-800 space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium mb-1">Role Name</label>
                            <input type="text" name="name" value="{{ $role->name }}" required class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Description</label>
                            <input type="text" name="description" value="{{ $role->description }}" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                        </div>
                    </div>
                    @php $assignedIds = $role->permissions()->pluck('permissions.id')->all(); @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto pr-1">
                        @foreach($permissionsByModule as $moduleKey => $perms)
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                                <div class="text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300 mb-2">{{ $modulesMeta[$moduleKey]['label'] ?? ucfirst($moduleKey) }}</div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($perms as $perm)
                                        <label class="inline-flex items-center gap-1.5 text-xs bg-white dark:bg-slate-900 px-2 py-1 rounded border border-slate-200 dark:border-slate-800 cursor-pointer">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked(in_array($perm->id, $assignedIds))>
                                            <span>{{ ucfirst($perm->action) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Save Role Permissions</button>
                    </div>
                </form>
                @endif
            </div>
        @endforeach

        <!-- Create Custom Role -->
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6">
            <h3 class="font-semibold text-base mb-4">Create Custom Role</h3>
            <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Role Title</label>
                        <input type="text" name="name" required placeholder="e.g. Regional Merchandiser" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Summary</label>
                        <input type="text" name="description" placeholder="Responsibilities of this role" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-64 overflow-y-auto">
                    @foreach($permissionsByModule as $moduleKey => $perms)
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                            <div class="text-xs font-semibold mb-1.5">{{ $modulesMeta[$moduleKey]['label'] ?? ucfirst($moduleKey) }}</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($perms as $perm)
                                    <label class="inline-flex items-center gap-1 text-xs">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}">
                                        <span>{{ $perm->action }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 dark:bg-amber-600 text-white text-xs font-semibold">Create Custom Role</button>
            </form>
        </div>
    </div>

    <!-- Staff Management Column -->
    <div class="space-y-6">
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <h3 class="font-semibold text-base mb-4">Administrator Accounts</h3>
            <div class="space-y-4 divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($staffUsers as $staff)
                    <form method="POST" action="{{ route('admin.roles.staff.update', $staff) }}" class="pt-4 first:pt-0 space-y-2.5">
                        @csrf @method('PUT')
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-semibold">{{ $staff->name }}</div>
                                <div class="text-xs text-slate-400">{{ $staff->email }}</div>
                            </div>
                            <select name="status" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1 text-xs">
                                <option value="active" @selected($staff->status === 'active')>Active</option>
                                <option value="suspended" @selected($staff->status === 'suspended')>Suspended</option>
                            </select>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($roles as $r)
                                <label class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 cursor-pointer">
                                    <input type="checkbox" name="role_ids[]" value="{{ $r->id }}" @checked($staff->roles->contains('id', $r->id))>
                                    <span>{{ $r->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <button type="submit" class="text-xs font-semibold text-amber-600 hover:underline">Update Access</button>
                    </form>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5">
            <h3 class="font-semibold text-base mb-4">Add Staff Account</h3>
            <form method="POST" action="{{ route('admin.roles.staff.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" required placeholder="Full Name" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                <input type="email" name="email" required placeholder="staff@store.com" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                <input type="password" name="password" required placeholder="Minimum 8-char password" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-sm">
                <div>
                    <div class="text-xs font-medium mb-1.5">Assign Roles</div>
                    <div class="space-y-1">
                        @foreach($roles as $r)
                            <label class="flex items-center gap-2 text-xs">
                                <input type="checkbox" name="role_ids[]" value="{{ $r->id }}">
                                <span>{{ $r->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Create Administrator</button>
            </form>
        </div>
    </div>
</div>
@endsection
