<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator Sign In — {{ $siteSettings['store_name'] ?? 'Commerce OS' }}</title>
    <link rel="icon" type="image/png" href="{{ $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="{{ $siteSettings['logo_dark_path'] ?: ($siteSettings['logo_path'] ?: asset('images/brand/nsb6-stacked.png')) }}"
                 alt="{{ $siteSettings['store_name'] ?? 'NSB6' }}"
                 class="h-24 w-auto mx-auto mb-4 object-contain drop-shadow-[0_10px_28px_rgba(0,0,0,0.55)]">
            <h1 class="text-xl font-semibold tracking-tight text-white">{{ $siteSettings['store_name'] ?? 'Commerce OS' }}</h1>
            <p class="text-sm text-slate-400 mt-1">Enterprise Administration Control Center</p>
        </div>

        <div class="rounded-2xl bg-slate-900 border border-slate-800 p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-5 rounded-xl bg-rose-950/60 border border-rose-800/70 px-4 py-3 text-sm text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Administrator Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-3 text-sm text-white focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-3 text-sm text-white focus:border-amber-500 focus:outline-none">
                </div>
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded bg-slate-950 border-slate-700 text-amber-500">
                        <span>Keep session active</span>
                    </label>
                    <a href="{{ route('home') }}" class="hover:text-amber-400">← Return to Storefront</a>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm transition cursor-pointer">
                    Sign In to Control Center
                </button>
            </form>
        </div>
    </div>
</body>
</html>
