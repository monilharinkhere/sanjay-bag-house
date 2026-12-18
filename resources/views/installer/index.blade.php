<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Production Setup Wizard — Sanjay Bag House</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/nsb6-favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0E1610] text-[#F2F1EC] antialiased py-10 px-4 sm:px-6">
<div x-data="{
        dbType: '{{ old('db_connection', $defaults['db_connection'] ?? 'mysql') }}',
        dbHost: '{{ old('db_host', $defaults['db_host'] ?? '127.0.0.1') }}',
        dbPort: '{{ old('db_port', $defaults['db_port'] ?? '3306') }}',
        dbName: '{{ old('db_database', $defaults['db_database'] ?? '') }}',
        dbUser: '{{ old('db_username', $defaults['db_username'] ?? '') }}',
        dbPass: '',
        testingDb: false,
        dbStatus: null,
        dbMessage: '',
        async testConnection() {
            this.testingDb = true;
            this.dbStatus = null;
            try {
                const res = await fetch('{{ route('install.test-db') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({
                        db_connection: this.dbType,
                        db_host: this.dbHost,
                        db_port: this.dbPort,
                        db_database: this.dbName,
                        db_username: this.dbUser,
                        db_password: this.dbPass
                    })
                });
                const payload = await res.json();
                this.dbStatus = res.ok && payload.ok ? 'ok' : 'err';
                this.dbMessage = payload.message || 'Connection check finished.';
            } catch (e) {
                this.dbStatus = 'err';
                this.dbMessage = 'Unable to reach test endpoint.';
            } finally {
                this.testingDb = false;
            }
        }
     }"
     class="max-w-4xl mx-auto space-y-8">

    <div class="text-center space-y-2">
        <img src="{{ asset('images/brand/nsb6-stacked.png') }}" alt="NSB6" class="h-24 w-auto mx-auto mb-3 object-contain drop-shadow-[0_10px_28px_rgba(0,0,0,0.5)]">
        <p class="font-mono text-[11px] uppercase tracking-[0.28em] text-[#D8BE8B]">[ NSB6 // PRODUCTION INSTALLER ]</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Platform Readiness &amp; Guided Setup</h1>
        <p class="text-sm text-[#B5C1B6] max-w-xl mx-auto">Verify server compatibility, test your Hostinger MySQL or SQLite connection, initialize schema &amp; RBAC, and lock installation.</p>
    </div>

    @if(session('error') || $errors->any())
        <div class="rounded-2xl border border-rose-500/40 bg-rose-950/60 p-4 text-sm text-rose-200 space-y-1">
            @if(session('error'))<div class="font-semibold">{{ session('error') }}</div>@endif
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- Pre-Flight Environment Audit -->
    <div class="rounded-3xl bg-[#141F17] border border-white/12 p-6 sm:p-8 space-y-5">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h2 class="text-lg font-bold">1. Environment &amp; Hostinger Readiness Checks</h2>
            <span class="px-3 py-1 rounded-full text-xs font-mono uppercase {{ $checks['all_passed'] ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                {{ $checks['all_passed'] ? 'ALL CHECKS PASSED' : 'ACTION REQUIRED' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-white/[0.04] flex items-center justify-between">
                <span>PHP {{ $checks['php_version'] }} (&gt;= 8.2)</span>
                <span class="{{ $checks['php_ok'] ? 'text-emerald-400' : 'text-rose-400' }} font-bold">{{ $checks['php_ok'] ? 'PASS' : 'FAIL' }}</span>
            </div>
            <div class="p-3 rounded-xl bg-white/[0.04] flex items-center justify-between">
                <span>Compiled Vite Assets</span>
                <span class="{{ $checks['frontend_assets_ok'] ? 'text-emerald-400' : 'text-rose-400' }} font-bold">{{ $checks['frontend_assets_ok'] ? 'READY' : 'MISSING' }}</span>
            </div>
            <div class="p-3 rounded-xl bg-white/[0.04] flex items-center justify-between">
                <span>APP_KEY Readiness</span>
                <span class="text-emerald-400 font-bold">{{ $checks['app_key_ok'] ? 'SET' : 'AUTO-GEN' }}</span>
            </div>

            @foreach($checks['extensions'] as $ext => $ok)
                <div class="p-3 rounded-xl bg-white/[0.04] flex items-center justify-between">
                    <span>ext-{{ $ext }}</span>
                    <span class="{{ $ok ? 'text-emerald-400' : 'text-rose-400' }} font-bold">{{ $ok ? 'OK' : 'MISSING' }}</span>
                </div>
            @endforeach

            @foreach($checks['permissions'] as $dir => $ok)
                <div class="p-3 rounded-xl bg-white/[0.04] flex items-center justify-between">
                    <span>{{ $dir }} writable</span>
                    <span class="{{ $ok ? 'text-emerald-400' : 'text-rose-400' }} font-bold">{{ $ok ? 'WRITABLE' : 'LOCKED' }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Setup Form -->
    <form method="POST" action="{{ route('install.run') }}" class="rounded-3xl bg-[#141F17] border border-white/12 p-6 sm:p-8 space-y-8">
        @csrf

        <!-- Store Identity -->
        <div class="space-y-4">
            <h2 class="text-lg font-bold border-b border-white/10 pb-3">2. Storefront Identity</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Store Name</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $defaults['store_name']) }}" required class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Public Support Email</label>
                    <input type="email" name="store_email" value="{{ old('store_email', 'concierge@sanjaybaghouse.com') }}" required class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Production URL</label>
                    <input type="url" name="app_url" value="{{ old('app_url', $defaults['app_url']) }}" required class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white font-mono">
                </div>
            </div>
        </div>

        <!-- Database Configuration -->
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">
                <h2 class="text-lg font-bold">3. Database Connection</h2>
                <button type="button" @click="testConnection()" :disabled="testingDb"
                        class="px-4 py-1.5 rounded-full border border-[#D8BE8B]/50 text-[#D8BE8B] text-xs font-semibold hover:bg-white/10 transition cursor-pointer">
                    <span x-text="testingDb ? 'Testing...' : 'Test Database Connection'"></span>
                </button>
            </div>

            <div x-show="dbStatus" class="p-3 rounded-xl text-xs"
                 :class="dbStatus === 'ok' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'"
                 x-text="dbMessage"></div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Database Engine</label>
                    <select name="db_connection" x-model="dbType" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                        <option value="mysql">MySQL / MariaDB (Hostinger Recommended)</option>
                        <option value="sqlite">Embedded SQLite</option>
                    </select>
                </div>
                <div x-show="dbType === 'mysql'">
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">MySQL Host</label>
                    <input type="text" name="db_host" x-model="dbHost" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white font-mono">
                </div>
                <div x-show="dbType === 'mysql'">
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">MySQL Port</label>
                    <input type="number" name="db_port" x-model="dbPort" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white font-mono">
                </div>
                <div x-show="dbType === 'mysql'">
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Database Name</label>
                    <input type="text" name="db_database" x-model="dbName" placeholder="u123456789_sanjaybag" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white font-mono">
                </div>
                <div x-show="dbType === 'mysql'">
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Database Username</label>
                    <input type="text" name="db_username" x-model="dbUser" placeholder="u123456789_admin" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white font-mono">
                </div>
                <div x-show="dbType === 'mysql'">
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Database Password</label>
                    <input type="password" name="db_password" x-model="dbPass" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
            </div>
        </div>

        <!-- Initial Super Administrator -->
        <div class="space-y-4">
            <h2 class="text-lg font-bold border-b border-white/10 pb-3">4. Initial Super Administrator</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Administrator Full Name</label>
                    <input type="text" name="admin_name" value="{{ old('admin_name', 'Sanjay Harinkhere') }}" required class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Administrator Email</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email', 'admin@sanjaybaghouse.com') }}" required class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Password (min 8 chars)</label>
                    <input type="password" name="admin_password" required minlength="8" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-[#D8BE8B]">Confirm Password</label>
                    <input type="password" name="admin_password_confirmation" required minlength="8" class="w-full rounded-xl bg-black/30 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 pt-2 text-xs text-[#C4CEC5] cursor-pointer">
                <input type="checkbox" name="install_demo_data" value="1" @checked(old('install_demo_data', false))>
                <span>Optional: Seed sample luxury carry catalog &amp; demo orders (leave unchecked for a clean zero-product production store)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-white/10 flex items-center justify-between gap-4">
            <span class="text-xs text-[#88968A]">Installer automatically locks upon completion.</span>
            <button type="submit" class="px-7 py-3.5 rounded-full bg-[#F2F1EC] text-[#111813] hover:bg-white font-bold text-xs uppercase tracking-[0.16em] transition cursor-pointer">
                Complete Setup &amp; Lock Installer ↗
            </button>
        </div>
    </form>
</div>
</body>
</html>
