<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $storeName }} — Private Preparation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/nsb6-favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! $themeCssVariables ?? '' !!}</style>
</head>
<body class="storefront-body min-h-screen flex items-center justify-center p-8">
    <div class="max-w-xl text-center space-y-6">
        <div class="inline-flex items-center justify-center rounded-2xl bg-[#0E1510] border border-[#D8BE8B]/35 px-6 py-4 shadow-xl">
            <img src="{{ asset('images/brand/nsb6-stacked.png') }}" alt="{{ $storeName }}" class="h-24 w-auto object-contain">
        </div>
        <div class="text-xs uppercase tracking-[0.3em] theme-accent font-semibold">Private Presentation</div>
        <h1 class="font-editorial text-4xl sm:text-5xl font-medium">{{ $storeName }}</h1>
        <div class="w-16 h-px bg-[var(--color-accent)] mx-auto"></div>
        <p class="text-base theme-muted leading-relaxed">{{ $message }}</p>
        <div class="pt-4">
            <a href="{{ route('admin.login') }}" class="text-xs uppercase tracking-widest theme-muted hover:underline">Administrator Entrance</a>
        </div>
    </div>
</body>
</html>
