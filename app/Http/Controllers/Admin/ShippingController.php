<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingZone;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShippingController extends Controller
{
    public function index(): View
    {
        return view('admin.shipping.index', [
            'zones' => ShippingZone::with('methods')->orderBy('sort_order')->get(),
        ]);
    }

    public function storeZone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'states_csv' => ['nullable', 'string'],
            'pin_codes' => ['nullable', 'string'],
            'restricted_pin_codes' => ['nullable', 'string'],
        ]);

        $states = array_values(array_filter(array_map('trim', explode(',', (string) ($data['states_csv'] ?? '')))));

        $zone = ShippingZone::create([
            'name' => $data['name'],
            'countries' => ['IN'],
            'states' => $states ?: null,
            'pin_codes' => $data['pin_codes'] ?? null,
            'restricted_pin_codes' => $data['restricted_pin_codes'] ?? null,
            'is_active' => true,
        ]);

        AuditLogService::log('shipping.zone_created', 'shipping', "Created shipping zone {$zone->name}", $zone);

        return back()->with('success', "Shipping zone '{$zone->name}' created.");
    }

    public function destroyZone(ShippingZone $zone): RedirectResponse
    {
        $zone->delete();

        return back()->with('success', 'Shipping zone removed.');
    }

    public function storeMethod(Request $request, ShippingZone $zone): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'calculation_type' => ['required', 'in:flat_rate,free_shipping,order_value,weight_based,local_pickup'],
            'cost' => ['required', 'numeric', 'min:0'],
            'free_above_amount' => ['nullable', 'numeric', 'min:0'],
            'rate_per_kg' => ['nullable', 'numeric', 'min:0'],
            'estimated_days_min' => ['required', 'integer', 'min:0', 'max:30'],
            'estimated_days_max' => ['required', 'integer', 'min:0', 'max:60'],
        ]);

        $zone->methods()->create([
            'name' => $data['name'],
            'code' => Str::slug($data['name']),
            'calculation_type' => $data['calculation_type'],
            'cost' => $data['cost'],
            'free_above_amount' => $data['free_above_amount'] ?? null,
            'rate_per_kg' => $data['rate_per_kg'] ?? null,
            'estimated_days_min' => $data['estimated_days_min'],
            'estimated_days_max' => $data['estimated_days_max'],
            'is_active' => true,
        ]);

        return back()->with('success', "Added shipping method '{$data['name']}'.");
    }

    public function destroyMethod(ShippingMethod $method): RedirectResponse
    {
        $method->delete();

        return back()->with('success', 'Shipping method deleted.');
    }
}
