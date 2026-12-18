@extends('layouts.admin')
@section('title', 'Shipping & Delivery Zones')
@section('breadcrumbs')<span>Shipping</span>@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Shipping Zones, PIN Rules & Delivery Rates</h1>
        <p class="text-sm text-slate-500">Configure regional shipping zones, PIN code ranges, restricted PINs, flat/weight/free rates, and local pickup.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <form method="POST" action="{{ route('admin.shipping.zones.store') }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3 text-xs">
            @csrf
            <h2 class="font-bold text-base">Create Shipping Zone</h2>
            <input type="text" name="name" required placeholder="Zone Name (e.g. Gujarat Express)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
            <input type="text" name="states_csv" placeholder="States (comma-separated, blank = All)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
            <input type="text" name="pin_codes" placeholder="PIN Ranges (e.g. 380001-380099, 400001)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
            <input type="text" name="restricted_pin_codes" placeholder="Non-Serviceable PINs (optional)" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">
            <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold">Add Zone</button>
        </form>

        <div class="lg:col-span-2 space-y-4">
            @foreach($zones as $zone)
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-4 text-xs">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-sm">{{ $zone->name }}</h3>
                            <p class="text-slate-400">States: {{ !empty($zone->states) ? implode(', ', $zone->states) : 'All Pan-India' }} @if($zone->pin_codes) · PINs: {{ $zone->pin_codes }} @endif</p>
                        </div>
                        <form method="POST" action="{{ route('admin.shipping.zones.destroy', $zone) }}">@csrf @method('DELETE')<button class="text-rose-600 hover:underline">Delete Zone</button></form>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($zone->methods as $m)
                            <div class="py-2 flex justify-between items-center">
                                <div>
                                    <strong>{{ $m->name }}</strong> ({{ $m->calculation_type }}) — @money((float) $m->cost) · {{ $m->estimated_days_min }}–{{ $m->estimated_days_max }} days
                                </div>
                                <form method="POST" action="{{ route('admin.shipping.methods.destroy', $m) }}">@csrf @method('DELETE')<button class="text-rose-500">✕</button></form>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('admin.shipping.methods.store', $zone) }}" class="grid grid-cols-2 sm:grid-cols-6 gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                        @csrf
                        <input type="text" name="name" required placeholder="Method Name" class="sm:col-span-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2.5 py-1.5">
                        <select name="calculation_type" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                            <option value="flat_rate">Flat Rate</option>
                            <option value="free_shipping">Free</option>
                            <option value="weight_based">Weight Based</option>
                            <option value="local_pickup">Store Pickup</option>
                        </select>
                        <input type="number" step="0.01" name="cost" value="0" placeholder="Cost" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                        <input type="hidden" name="estimated_days_min" value="2">
                        <input type="number" name="estimated_days_max" value="5" placeholder="Days" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-2 py-1.5">
                        <button class="rounded-lg bg-slate-900 dark:bg-amber-600 text-white font-semibold py-1.5">+ Rate</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
