<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-Factor Verification — {{ $siteSettings['store_name'] ?? 'Admin' }}</title>
    <link rel="icon" type="image/png" href="{{ $siteSettings['favicon_path'] ?: asset('images/brand/nsb6-favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center p-6">
    <div class="w-full max-w-md rounded-2xl bg-slate-900 border border-slate-800 p-8 shadow-2xl">
        <img src="{{ asset('images/brand/nsb6-mark.png') }}" alt="NSB6" class="h-12 w-auto mb-4 object-contain">
        <h1 class="text-xl font-semibold text-white">Two-Factor Security Check</h1>
        <p class="text-sm text-slate-400 mt-1 mb-6">Enter the 6-digit code from your authenticator app or an 8-character recovery code.</p>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-950/60 border border-rose-800 px-4 py-3 text-sm text-rose-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.2fa.verify') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Verification or Recovery Code</label>
                <input type="text" name="code" required autofocus autocomplete="one-time-code" placeholder="000000"
                       class="w-full rounded-xl bg-slate-950 border border-slate-800 px-4 py-3 text-center tracking-widest text-lg font-mono text-white focus:border-amber-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm transition cursor-pointer">
                Verify Identity
            </button>
        </form>
    </div>
</body>
</html>
