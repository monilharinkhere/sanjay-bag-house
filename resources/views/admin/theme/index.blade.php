@extends('layouts.admin')
@section('title', 'Theme Customization Studio')
@section('breadcrumbs')<span>Theme Studio</span>@endsection

@section('content')
<div x-data="{
        primary: '{{ $tokens['primary_color'] }}',
        secondary: '{{ $tokens['secondary_color'] }}',
        accent: '{{ $tokens['accent_color'] }}',
        bg: '{{ $tokens['background_color'] }}',
        surface: '{{ $tokens['surface_color'] }}',
        text: '{{ $tokens['text_color'] }}',
        radius: '{{ $tokens['border_radius'] }}',
        headingFont: @js($tokens['heading_font'])
     }" class="space-y-6">

    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Theme Customization Studio</h1>
            <p class="text-sm text-slate-500">Switch luxury presets non-destructively or fine-tune every CSS design token across the storefront.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.theme.duplicate', $activePreset) }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="name" placeholder="Clone as Custom Preset..." required class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
                <button class="px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold cursor-pointer">Save New Preset</button>
            </form>
            <a href="{{ url('/') }}" target="_blank" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold">Open Live Storefront ↗</a>
        </div>
    </div>

    <!-- 6 Built-in & Custom Theme Presets Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($presets as $preset)
            @php $pt = $preset->tokens ?? []; @endphp
            <div class="rounded-2xl bg-white dark:bg-slate-900 border-2 {{ $preset->is_active ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200 dark:border-slate-800' }} p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <h3 class="font-bold text-sm">{{ $preset->name }}</h3>
                        @if($preset->is_active)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-600">Active Theme</span>
                        @else
                            <span class="text-[11px] text-slate-400">{{ $preset->is_system ? 'Built-in Preset' : 'Custom Preset' }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mb-4">{{ $preset->description }}</p>

                    <div class="flex items-center gap-2">
                        @foreach(['background_color', 'surface_color', 'primary_color', 'accent_color', 'text_color'] as $ck)
                            <span class="w-7 h-7 rounded-full border border-slate-300 shadow-xs" style="background: {{ $pt[$ck] ?? '#000' }}" title="{{ $ck }}"></span>
                        @endforeach
                    </div>
                </div>

                @if(!$preset->is_active)
                    <form method="POST" action="{{ route('admin.theme.activate', $preset) }}">
                        @csrf
                        <button class="w-full py-2 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-amber-500 hover:text-amber-600 text-xs font-semibold transition cursor-pointer">
                            Activate {{ $preset->name }}
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Live Token Editor + Real-Time Component Preview -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('admin.theme.tokens', $activePreset) }}" class="xl:col-span-2 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-6">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-base">Editing Active Preset: {{ $activePreset->name }}</h2>
                    <p class="text-xs text-slate-500">All CSS variables update globally across header, cards, builder sections, cart, and checkout.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold cursor-pointer">Save Design Tokens</button>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Color System</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                    <div><label class="block mb-1 font-medium">Primary Brand</label><input type="color" name="primary_color" x-model="primary" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Secondary Tone</label><input type="color" name="secondary_color" x-model="secondary" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Accent Highlight</label><input type="color" name="accent_color" x-model="accent" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Page Background</label><input type="color" name="background_color" x-model="bg" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Card Surface</label><input type="color" name="surface_color" x-model="surface" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Primary Text</label><input type="color" name="text_color" x-model="text" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Muted Text</label><input type="color" name="text_muted_color" value="{{ $tokens['text_muted_color'] }}" class="w-full h-10 rounded-lg cursor-pointer"></div>
                    <div><label class="block mb-1 font-medium">Border Subtle</label><input type="color" name="border_color" value="{{ $tokens['border_color'] }}" class="w-full h-10 rounded-lg cursor-pointer"></div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Typography, Radius & Layout Architecture</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <label class="block mb-1 font-medium">Heading Font Family</label>
                        <select name="heading_font" x-model="headingFont" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(["'Cormorant Garamond', Georgia, serif" => 'Cormorant Garamond', "'Playfair Display', Georgia, serif" => 'Playfair Display', "'Space Grotesk', system-ui, sans-serif" => 'Space Grotesk', "'Plus Jakarta Sans', system-ui, sans-serif" => 'Plus Jakarta Sans', "'Inter', system-ui, sans-serif" => 'Inter'] as $fk => $fl)
                                <option value="{{ $fk }}" @selected($tokens['heading_font'] === $fk)>{{ $fl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Body Font Family</label>
                        <select name="body_font" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(["'Plus Jakarta Sans', system-ui, sans-serif" => 'Plus Jakarta Sans', "'Inter', system-ui, sans-serif" => 'Inter', "'Space Grotesk', system-ui, sans-serif" => 'Space Grotesk'] as $fk => $fl)
                                <option value="{{ $fk }}" @selected($tokens['body_font'] === $fk)>{{ $fl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Storefront Default Mode</label>
                        <select name="appearance_mode" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            <option value="light" @selected($tokens['appearance_mode'] === 'light')>Light Editorial</option>
                            <option value="dark" @selected($tokens['appearance_mode'] === 'dark')>Dark Obsidian</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Button Style</label>
                        <select name="button_style" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['sharp' => 'Sharp Architectural', 'solid' => 'Rounded Modern', 'pill' => 'Luxury Pill'] as $bk => $bl)
                                <option value="{{ $bk }}" @selected($tokens['button_style'] === $bk)>{{ $bl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Card Corner Radius</label>
                        <select name="border_radius" x-model="radius" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['0px' => 'Sharp (0px)', '2px' => 'Editorial (2px)', '8px' => 'Subtle (8px)', '14px' => 'Modern (14px)', '20px' => 'Soft Luxury (20px)'] as $rk => $rl)
                                <option value="{{ $rk }}" @selected($tokens['border_radius'] === $rk)>{{ $rl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Product Card Style</label>
                        <select name="product_card_style" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['editorial' => 'Editorial Portrait', 'minimal' => 'Borderless Minimal', 'elevated' => 'Elevated Card', 'framed' => 'Classic Framed'] as $ck => $cl)
                                <option value="{{ $ck }}" @selected($tokens['product_card_style'] === $ck)>{{ $cl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Section Spacing</label>
                        <select name="section_spacing" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['compact' => 'Compact', 'balanced' => 'Balanced', 'spacious' => 'Luxury Spacious'] as $sk => $sl)
                                <option value="{{ $sk }}" @selected($tokens['section_spacing'] === $sk)>{{ $sl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Shadow Intensity</label>
                        <select name="shadow_intensity" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['none' => 'Flat Editorial', 'subtle' => 'Subtle', 'medium' => 'Medium', 'elevated' => 'Elevated'] as $shk => $shl)
                                <option value="{{ $shk }}" @selected($tokens['shadow_intensity'] === $shk)>{{ $shl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Animation Intensity</label>
                        <select name="animation_intensity" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                            @foreach(['none' => 'Disabled', 'subtle' => 'Subtle Micro-Motion', 'cinematic' => 'Cinematic Reveal'] as $ak => $al)
                                <option value="{{ $ak }}" @selected($tokens['animation_intensity'] === $ak)>{{ $al }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Custom Storefront CSS Override (Optional)</label>
                <textarea name="custom_css" rows="4" placeholder="/* Custom CSS rules scoped to storefront */"
                          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 p-3 text-xs font-mono">{{ $activePreset->custom_css }}</textarea>
            </div>
        </form>

        <!-- Live Interactive Preview Card -->
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 transition-all"
             :style="`background:${bg}; color:${text}`">
            <div class="text-[11px] uppercase tracking-widest font-semibold" :style="`color:${accent}`">Live Token Preview</div>
            <div class="p-6 border border-black/10 space-y-4 shadow-sm"
                 :style="`background:${surface}; border-radius:${radius}`">
                <span class="inline-block px-2.5 py-1 text-[10px] uppercase tracking-widest font-semibold text-white"
                      :style="`background:${accent}; border-radius:999px`">Signature Piece</span>
                <h3 class="text-2xl font-semibold leading-snug" :style="`font-family:${headingFont}`">
                    Heritage Full-Grain Leather Weekender
                </h3>
                <p class="text-xs opacity-75 leading-relaxed">
                    Hand-burnished vegetable-tanned hide paired with solid brushed brass hardware and cabin-approved proportions.
                </p>
                <div class="flex items-center justify-between pt-2">
                    <span class="text-lg font-bold">₹18,500</span>
                    <button type="button" class="px-4 py-2 text-xs font-semibold text-white"
                            :style="`background:${primary}; border-radius:${radius}`">
                        Add to Bag
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
