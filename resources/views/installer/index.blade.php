<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Platform Setup Wizard — Step {{ $step }} of 7</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-950 text-stone-100 flex items-center justify-center p-4 sm:p-8">
<div class="w-full max-w-3xl rounded-3xl bg-stone-900 border border-stone-800 shadow-2xl overflow-hidden">
    <!-- Header & 7-Step Progress -->
    <div class="p-6 sm:p-8 bg-gradient-to-r from-stone-950 via-stone-900 to-amber-950/40 border-b border-stone-800">
        <div class="flex items-center justify-between text-xs uppercase tracking-[0.22em] text-amber-400 font-semibold">
            <span>Guided Deployment Wizard</span>
            <span>Step {{ $step }} of 7</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold mt-2">Sanjay Bag House Commerce Suite</h1>
        <div class="grid grid-cols-7 gap-1.5 mt-5">
            @for($i = 1; $i <= 7; $i++)
                <div class="h-1.5 rounded-full {{ $i <= $step ? 'bg-amber-500' : 'bg-stone-800' }}"></div>
            @endfor
        </div>
    </div>

    <div class="p-6 sm:p-8 space-y-6 text-sm">
        @if(session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs">{{ $errors->first() }}</div>
        @endif

        @if($step === 1)
            <div class="space-y-4">
                <h2 class="text-xl font-bold">1. Welcome to Your Luxury Commerce Platform</h2>
                <p class="text-stone-400 leading-relaxed">This guided installer prepares your Hostinger or cloud server in under two minutes: verifying PHP extensions, checking writable storage folders, testing your MySQL or SQLite database, running 45+ migrations, creating your Super Admin account, and locking `/install` automatically.</p>
                <div class="flex justify-end pt-4">
                    <a href="{{ route('install.index', ['step' => 2]) }}" class="px-6 py-3 rounded-xl bg-amber-600 text-white font-semibold text-xs uppercase tracking-wider">Begin Server Check →</a>
                </div>
            </div>

        @elseif($step === 2)
            <div class="space-y-4">
                <h2 class="text-xl font-bold">2. Server Requirements Verification</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    @foreach($requirements as $label => $ok)
                        <div class="p-3 rounded-xl bg-stone-950 border border-stone-800 flex justify-between items-center">
                            <span>{{ $label }}</span>
                            <span class="font-bold {{ $ok ? 'text-emerald-400' : 'text-rose-400' }}">{{ $ok ? 'PASSED ✓' : 'MISSING ✕' }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between pt-4">
                    <a href="{{ route('install.index', ['step' => 1]) }}" class="px-4 py-2.5 rounded-xl border border-stone-700 text-xs">← Back</a>
                    @if($requirementsPassed)
                        <a href="{{ route('install.index', ['step' => 3]) }}" class="px-6 py-2.5 rounded-xl bg-amber-600 text-white font-semibold text-xs">Continue →</a>
                    @endif
                </div>
            </div>

        @elseif($step === 3)
            <div class="space-y-4">
                <h2 class="text-xl font-bold">3. Directory Permissions</h2>
                <div class="space-y-2 text-xs">
                    @foreach($permissions as $dir => $ok)
                        <div class="p-3 rounded-xl bg-stone-950 border border-stone-800 flex justify-between items-center font-mono">
                            <span>{{ $dir }}</span>
                            <span class="font-sans font-bold {{ $ok ? 'text-emerald-400' : 'text-rose-400' }}">{{ $ok ? 'WRITABLE ✓' : 'CHMOD 775 REQUIRED' }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between pt-4">
                    <a href="{{ route('install.index', ['step' => 2]) }}" class="px-4 py-2.5 rounded-xl border border-stone-700 text-xs">← Back</a>
                    @if($permissionsPassed)
                        <a href="{{ route('install.index', ['step' => 4]) }}" class="px-6 py-2.5 rounded-xl bg-amber-600 text-white font-semibold text-xs">Configure Database →</a>
                    @endif
                </div>
            </div>

        @elseif($step === 4)
            <form x-data="{ driver: '{{ config('database.default', 'mysql') }}', testMsg: '', testOk: false, async testDb() {
                    const fd = new FormData($el);
                    const res = await fetch('{{ route('install.test-db') }}', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: fd });
                    const d = await res.json();
                    this.testOk = !!d.ok; this.testMsg = d.message || 'Error';
                } }" method="POST" action="{{ route('install.env') }}" class="space-y-4 text-xs">
                @csrf
                <h2 class="text-xl font-bold text-sm sm:text-xl">4. Environment & Database Connection</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block mb-1 text-stone-400">Application Name</label><input type="text" name="app_name" value="Sanjay Bag House" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Storefront URL</label><input type="url" name="app_url" value="{{ request()->getSchemeAndHttpHost() }}" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                </div>
                <div>
                    <label class="block mb-1 text-stone-400">Database Engine</label>
                    <select name="db_connection" x-model="driver" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5">
                        <option value="mysql">MySQL / MariaDB (Recommended for Hostinger Production)</option>
                        <option value="sqlite">SQLite (Zero-Configuration Single File)</option>
                    </select>
                </div>
                <div x-show="driver === 'mysql'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block mb-1 text-stone-400">MySQL Host</label><input type="text" name="db_host" value="127.0.0.1" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">MySQL Port</label><input type="text" name="db_port" value="3306" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Database Name</label><input type="text" name="db_database" placeholder="u123456_sbh" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Database Username</label><input type="text" name="db_username" placeholder="u123456_admin" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div class="sm:col-span-2"><label class="block mb-1 text-stone-400">Database Password</label><input type="password" name="db_password" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                </div>
                <div x-show="testMsg" :class="testOk ? 'text-emerald-400' : 'text-rose-400'" class="font-semibold" x-text="testMsg"></div>
                <div class="flex justify-between pt-3">
                    <button type="button" @click="testDb()" class="px-4 py-2.5 rounded-xl border border-amber-500/50 text-amber-400 font-semibold cursor-pointer">Test Connection</button>
                    <button class="px-6 py-2.5 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">Save & Continue →</button>
                </div>
            </form>

        @elseif($step === 5)
            <form method="POST" action="{{ route('install.migrate') }}" class="space-y-4">
                @csrf
                <h2 class="text-xl font-bold">5. Database Schema Migration & Core Seeding</h2>
                <p class="text-stone-400 text-xs leading-relaxed">Click below to create all 45+ normalized commerce tables, 7 RBAC roles, 6 luxury theme presets, default shipping zones, payment gateways, and transactional email templates.</p>
                <div class="flex justify-end pt-3">
                    <button class="px-6 py-3 rounded-xl bg-amber-600 text-white font-semibold text-xs uppercase tracking-wider cursor-pointer">Run Migrations & Core Seed →</button>
                </div>
            </form>

        @else
            <form method="POST" action="{{ route('install.finalize') }}" class="space-y-4 text-xs">
                @csrf
                <h2 class="text-xl font-bold text-sm sm:text-xl">6 & 7. Store Identity, Super Admin & Lock</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block mb-1 text-stone-400">Store Name *</label><input type="text" name="store_name" value="Sanjay Bag House" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Tagline</label><input type="text" name="store_tagline" value="Architectural Leather Goods & Fine Travel Carry" class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Currency Code *</label><input type="text" name="currency_code" value="INR" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Currency Symbol *</label><input type="text" name="currency_symbol" value="₹" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                </div>

                <div class="border-t border-stone-800 pt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label class="block mb-1 text-stone-400">Super Admin Full Name *</label><input type="text" name="admin_name" value="Sanjay Harinkhere" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Super Admin Email *</label><input type="email" name="admin_email" value="admin@sanjaybaghouse.com" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Admin Password (min 8 chars) *</label><input type="password" name="admin_password" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                    <div><label class="block mb-1 text-stone-400">Confirm Password *</label><input type="password" name="admin_password_confirmation" required class="w-full rounded-xl bg-stone-950 border border-stone-800 px-3.5 py-2.5"></div>
                </div>

                <label class="flex items-start gap-3 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 cursor-pointer">
                    <input type="checkbox" name="install_demo_data" value="1" checked class="mt-0.5">
                    <div>
                        <div class="font-bold text-amber-300">Install Sanjay Bag House Luxury Showcase Catalog (Optional & Removable)</div>
                        <div class="text-stone-400 mt-0.5">Seeds sample leather briefcases, cabin luggage, weekender duffels, homepage visual sections, coupons, and demo orders. Can be purged in 1 click anytime from Admin → System & Backups.</div>
                    </div>
                </label>

                <div class="flex justify-end pt-2">
                    <button class="px-7 py-3 rounded-xl bg-amber-600 text-white font-bold uppercase tracking-wider cursor-pointer">Complete Setup & Lock Installer ✓</button>
                </div>
            </form>
        @endif
    </div>
</div>
</body>
</html>
