<?php

namespace App\Services;

use App\Models\ShippingMethod;
use App\Models\ShippingZone;

class ShippingService
{
    public function __construct(private readonly SettingsService $settings) {}

    /**
     * Evaluate available shipping methods for a destination & cart subtotal/weight.
     */
    public function availableRates(float $subtotal, int $totalWeightGrams = 900, string $country = 'IN', string $state = '', string $postalCode = '', bool $couponFreeShipping = false): array
    {
        $postalCode = trim($postalCode);
        $zones = ShippingZone::with('activeMethods')->where('is_active', true)->orderBy('sort_order')->get();

        $matchedZone = null;
        foreach ($zones as $zone) {
            if ($postalCode !== '' && $this->pinMatchesList($postalCode, (string) $zone->restricted_pin_codes)) {
                return [
                    'serviceable' => false,
                    'message' => "Delivery is currently restricted for PIN code {$postalCode}.",
                    'rates' => [],
                ];
            }

            if ($this->zoneMatches($zone, $country, $state, $postalCode)) {
                $matchedZone = $zone;
                break;
            }
        }

        if (! $matchedZone) {
            $matchedZone = $zones->first();
        }

        if (! $matchedZone) {
            return [
                'serviceable' => true,
                'message' => null,
                'rates' => [[
                    'id' => null,
                    'code' => 'standard',
                    'name' => 'Insured Standard Delivery',
                    'cost' => 0.0,
                    'formatted_cost' => 'Complimentary',
                    'eta' => '3–5 business days',
                    'estimated_days_max' => 5,
                ]],
            ];
        }

        $globalFreeThreshold = (float) $this->settings->get('free_shipping_threshold', 0);
        $rates = [];

        foreach ($matchedZone->activeMethods as $method) {
            if ($method->min_order_amount !== null && $subtotal < (float) $method->min_order_amount) {
                continue;
            }
            if ($method->max_order_amount !== null && $subtotal > (float) $method->max_order_amount) {
                continue;
            }

            $cost = $this->calculateMethodCost($method, $subtotal, $totalWeightGrams, $globalFreeThreshold, $couponFreeShipping);

            $rates[] = [
                'id' => $method->id,
                'code' => $method->code,
                'name' => $method->name,
                'calculation_type' => $method->calculation_type,
                'cost' => round($cost, 2),
                'formatted_cost' => $cost <= 0 ? 'Complimentary' : $this->settings->formatMoney($cost),
                'eta' => "{$method->estimated_days_min}–{$method->estimated_days_max} business days",
                'estimated_days_max' => (int) $method->estimated_days_max,
            ];
        }

        return [
            'serviceable' => true,
            'zone_name' => $matchedZone->name,
            'message' => null,
            'rates' => $rates,
        ];
    }

    private function calculateMethodCost(ShippingMethod $method, float $subtotal, int $weightGrams, float $globalFreeThreshold, bool $couponFreeShipping): float
    {
        if ($couponFreeShipping && $method->calculation_type !== 'express') {
            return 0.0;
        }

        if ($method->free_above_amount !== null && (float) $method->free_above_amount > 0 && $subtotal >= (float) $method->free_above_amount) {
            return 0.0;
        }

        return match ($method->calculation_type) {
            'free_shipping', 'local_pickup' => 0.0,
            'weight_based' => max((float) $method->cost, ceil(max(100, $weightGrams) / 1000) * (float) ($method->rate_per_kg ?: $method->cost)),
            'order_value' => ($globalFreeThreshold > 0 && $subtotal >= $globalFreeThreshold) ? 0.0 : (float) $method->cost,
            default => ($globalFreeThreshold > 0 && $subtotal >= $globalFreeThreshold && $method->code === 'standard') ? 0.0 : (float) $method->cost,
        };
    }

    private function zoneMatches(ShippingZone $zone, string $country, string $state, string $postalCode): bool
    {
        $countries = $zone->countries ?? [];
        if (! empty($countries) && ! in_array('*', $countries, true) && ! in_array(strtoupper($country), $countries, true)) {
            return false;
        }

        $states = array_filter($zone->states ?? []);
        if (! empty($states) && $state !== '') {
            $matchedState = collect($states)->contains(fn ($s) => strcasecmp(trim($s), trim($state)) === 0);
            if (! $matchedState) {
                return false;
            }
        }

        if (! empty(trim((string) $zone->pin_codes))) {
            return $postalCode !== '' && $this->pinMatchesList($postalCode, (string) $zone->pin_codes);
        }

        return true;
    }

    public function pinMatchesList(string $postalCode, string $list): bool
    {
        if (trim($list) === '') {
            return false;
        }

        $tokens = array_filter(array_map('trim', preg_split('/[\s,]+/', $list) ?: []));
        foreach ($tokens as $tok) {
            if (str_contains($tok, '-') && is_numeric($postalCode)) {
                [$min, $max] = array_map('trim', explode('-', $tok, 2));
                if (is_numeric($min) && is_numeric($max) && (int) $postalCode >= (int) $min && (int) $postalCode <= (int) $max) {
                    return true;
                }
            } elseif (strcasecmp($tok, $postalCode) === 0) {
                return true;
            }
        }

        return false;
    }
}
