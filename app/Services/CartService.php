<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class CartService
{
    public function __construct(private readonly SettingsService $settings) {}

    public function currentCart(bool $create = false): ?Cart
    {
        if (! Schema::hasTable('carts')) {
            return null;
        }

        $user = Auth::user();
        $sessionId = session()->getId();
        $sessionCartId = session('active_cart_id');

        $cart = Cart::with(['items.product.primaryCategory', 'items.variant'])
            ->whereNull('converted_order_id')
            ->where(function ($q) use ($user, $sessionId, $sessionCartId) {
                if ($user) {
                    $q->where('user_id', $user->id);
                    if ($sessionCartId) {
                        $q->orWhere('id', (int) $sessionCartId);
                    }
                } else {
                    $q->where('session_id', $sessionId);
                    if ($sessionCartId) {
                        $q->orWhere('id', (int) $sessionCartId);
                    }
                }
            })
            ->latest('id')
            ->first();

        if ($cart && $user && ! $cart->user_id) {
            $cart->update([
                'user_id' => $user->id,
                'customer_email' => $cart->customer_email ?: $user->email,
                'customer_name' => $cart->customer_name ?: $user->name,
            ]);
        }

        if (! $cart && $create) {
            $cart = Cart::create([
                'user_id' => $user?->id,
                'session_id' => $sessionId,
                'customer_email' => $user?->email,
                'customer_name' => $user?->name,
                'currency' => (string) $this->settings->get('currency_code', 'INR'),
                'last_activity_at' => now(),
            ]);
            $cart->setRelation('items', collect());
        }

        if ($cart) {
            session(['active_cart_id' => $cart->id]);
        }

        return $cart;
    }

    public function addItem(int $productId, int $quantity = 1, ?int $variantId = null): Cart
    {
        $quantity = max(1, $quantity);
        $product = Product::publishedForStorefront()->with('variants')->findOrFail($productId);
        $variant = null;

        if ($product->product_type === 'variable' || $variantId !== null) {
            $variant = $variantId
                ? ProductVariant::where('product_id', $product->id)->where('is_active', true)->findOrFail($variantId)
                : $product->variants->firstWhere('is_active', true);
        }

        $available = $variant
            ? max(0, (int) $variant->stock_quantity - (int) $variant->reserved_quantity)
            : $product->availableStock();

        $cart = $this->currentCart(true);
        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $desiredQty = ($existing?->quantity ?? 0) + $quantity;
        if ($product->manage_stock && ! $product->allow_backorders && $desiredQty > $available) {
            throw new RuntimeException("Only {$available} unit(s) available in stock for {$product->name}.");
        }

        $unitPrice = $variant ? $variant->effectivePrice() : $product->effectivePrice();

        if ($existing) {
            $existing->update(['quantity' => $desiredQty, 'unit_price' => $unitPrice]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'quantity' => $desiredQty,
                'unit_price' => $unitPrice,
                'options' => $variant?->option_values,
            ]);
        }

        $cart->update(['last_activity_at' => now()]);

        return $cart->fresh(['items.product.primaryCategory', 'items.variant']);
    }

    public function updateQuantity(int $itemId, int $quantity): Cart
    {
        $cart = $this->currentCart(true);
        $item = $cart->items()->with(['product', 'variant'])->findOrFail($itemId);

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $available = $item->variant
                ? max(0, (int) $item->variant->stock_quantity - (int) $item->variant->reserved_quantity)
                : $item->product->availableStock();

            if ($item->product->manage_stock && ! $item->product->allow_backorders && $quantity > $available) {
                throw new RuntimeException("Only {$available} unit(s) remaining in stock.");
            }
            $item->update(['quantity' => $quantity]);
        }

        $cart->update(['last_activity_at' => now()]);

        return $cart->fresh(['items.product.primaryCategory', 'items.variant']);
    }

    public function removeItem(int $itemId): Cart
    {
        $cart = $this->currentCart(true);
        $cart->items()->where('id', $itemId)->delete();
        $cart->update(['last_activity_at' => now()]);

        return $cart->fresh(['items.product.primaryCategory', 'items.variant']);
    }

    public function applyCoupon(string $code, ?string $customerEmail = null): Coupon
    {
        $cart = $this->currentCart(true);
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();

        if (! $coupon || ! $coupon->isCurrentlyValid()) {
            throw new RuntimeException('This coupon code is invalid or expired.');
        }

        $calc = $this->calculateTotals($cart, '', $coupon->code, $customerEmail);
        if ($calc['coupon_error']) {
            throw new RuntimeException($calc['coupon_error']);
        }

        $cart->update(['coupon_code' => strtoupper($coupon->code), 'last_activity_at' => now()]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        $cart = $this->currentCart(false);
        $cart?->update(['coupon_code' => null]);
    }

    public function calculateTotals(?Cart $cart = null, string $destinationState = '', ?string $overrideCouponCode = null, ?string $customerEmail = null, float $shippingCost = 0.0, float $paymentFee = 0.0): array
    {
        $cart ??= $this->currentCart(false);
        $items = $cart ? $cart->items : collect();

        $subtotal = 0.0;
        $totalWeightGrams = 0;
        $count = 0;

        foreach ($items as $item) {
            if (! $item->product) {
                continue;
            }
            $unit = $item->variant ? $item->variant->effectivePrice() : $item->product->effectivePrice();
            $subtotal += $unit * $item->quantity;
            $totalWeightGrams += ((int) ($item->product->weight_grams ?: 800)) * $item->quantity;
            $count += $item->quantity;
        }

        // Coupon Validation & Discount Calculation
        $couponCode = $overrideCouponCode ?? $cart?->coupon_code;
        $discountTotal = 0.0;
        $couponFreeShipping = false;
        $couponError = null;
        $appliedCoupon = null;

        if ($couponCode && $subtotal > 0) {
            $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->first();
            if (! $coupon || ! $coupon->isCurrentlyValid()) {
                $couponError = 'Coupon is inactive or expired.';
            } elseif ($subtotal < (float) $coupon->min_order_amount) {
                $couponError = 'Minimum order of '.$this->settings->formatMoney((float) $coupon->min_order_amount).' required for this coupon.';
            } else {
                $emailToCheck = $customerEmail ?: Auth::user()?->email;
                if ($coupon->usage_limit_per_customer && $emailToCheck) {
                    $usedByCustomer = Order::where('customer_email', $emailToCheck)
                        ->whereRaw('UPPER(coupon_code) = ?', [strtoupper($coupon->code)])
                        ->whereNotIn('status', ['cancelled'])
                        ->count();
                    if ($usedByCustomer >= $coupon->usage_limit_per_customer) {
                        $couponError = 'You have already reached the usage limit for this coupon.';
                    }
                }

                if (! $couponError) {
                    $eligibleSubtotal = $this->eligibleSubtotalForCoupon($items, $coupon);
                    if ($eligibleSubtotal <= 0 && $coupon->type !== 'free_shipping') {
                        $couponError = 'Coupon does not apply to items currently in your bag.';
                    } else {
                        $appliedCoupon = $coupon;
                        if ($coupon->type === 'percentage') {
                            $discountTotal = round($eligibleSubtotal * ((float) $coupon->value / 100), 2);
                            if ($coupon->max_discount_amount !== null && $discountTotal > (float) $coupon->max_discount_amount) {
                                $discountTotal = (float) $coupon->max_discount_amount;
                            }
                        } elseif ($coupon->type === 'fixed_amount') {
                            $discountTotal = min($eligibleSubtotal, (float) $coupon->value);
                        } elseif ($coupon->type === 'free_shipping') {
                            $couponFreeShipping = true;
                        }
                    }
                }
            }
        }

        $taxableAmount = max(0.0, $subtotal - $discountTotal);

        // Tax / Indian GST Engine (CGST + SGST intra-state vs IGST inter-state)
        $taxEnabled = (bool) $this->settings->get('tax_enabled', true);
        $taxRate = (float) $this->settings->get('default_tax_rate', 18);
        $pricesIncludeTax = (bool) $this->settings->get('prices_include_tax', true);
        $businessState = trim((string) $this->settings->get('business_state', 'Gujarat'));
        $isIntraState = $destinationState === '' || strcasecmp(trim($destinationState), $businessState) === 0;

        $taxTotal = 0.0;
        if ($taxEnabled && $taxRate > 0 && $taxableAmount > 0) {
            $taxTotal = $pricesIncludeTax
                ? round($taxableAmount - ($taxableAmount / (1 + ($taxRate / 100))), 2)
                : round($taxableAmount * ($taxRate / 100), 2);
        }

        $taxBreakdown = $isIntraState
            ? ['mode' => 'CGST_SGST', 'rate' => $taxRate, 'cgst' => round($taxTotal / 2, 2), 'sgst' => round($taxTotal - round($taxTotal / 2, 2), 2), 'igst' => 0.0, 'inclusive' => $pricesIncludeTax]
            : ['mode' => 'IGST', 'rate' => $taxRate, 'cgst' => 0.0, 'sgst' => 0.0, 'igst' => $taxTotal, 'inclusive' => $pricesIncludeTax];

        $grandTotal = round(
            $taxableAmount + ($pricesIncludeTax ? 0.0 : $taxTotal) + $shippingCost + $paymentFee,
            2
        );

        return [
            'count' => $count,
            'weight_grams' => $totalWeightGrams,
            'subtotal' => round($subtotal, 2),
            'discount_total' => round($discountTotal, 2),
            'shipping_total' => round($shippingCost, 2),
            'payment_fee' => round($paymentFee, 2),
            'tax_rate' => $taxRate,
            'tax_total' => round($taxTotal, 2),
            'tax_breakdown' => $taxBreakdown,
            'grand_total' => max(0.0, $grandTotal),
            'coupon_code' => $appliedCoupon?->code,
            'coupon_free_shipping' => $couponFreeShipping,
            'coupon_error' => $couponError,
        ];
    }

    public function summaryPayload(?Cart $cart = null): array
    {
        $cart ??= $this->currentCart(false);
        $totals = $this->calculateTotals($cart);
        $freeThreshold = (float) $this->settings->get('free_shipping_threshold', 4999);
        $remaining = max(0.0, $freeThreshold - $totals['subtotal']);
        $progress = $freeThreshold > 0 ? min(100, round(($totals['subtotal'] / $freeThreshold) * 100)) : 100;

        $serializedItems = ($cart ? $cart->items : collect())->filter(fn ($i) => $i->product !== null)->map(function (CartItem $item) {
            $unit = $item->variant ? $item->variant->effectivePrice() : $item->product->effectivePrice();

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->product_variant_id,
                'name' => $item->product->name,
                'variant_name' => $item->variant?->name,
                'sku' => $item->variant?->sku ?: $item->product->sku,
                'quantity' => $item->quantity,
                'unit_price' => $unit,
                'formatted_unit_price' => $this->settings->formatMoney($unit),
                'line_total' => round($unit * $item->quantity, 2),
                'formatted_line_total' => $this->settings->formatMoney($unit * $item->quantity),
                'image' => $item->product->primaryImageUrl(),
                'url' => route('product.show', $item->product->slug),
            ];
        })->values()->all();

        return array_merge($totals, [
            'items' => $serializedItems,
            'free_shipping_threshold' => $freeThreshold,
            'free_shipping_remaining' => $remaining,
            'free_shipping_progress' => $progress,
            'formatted_subtotal' => $this->settings->formatMoney($totals['subtotal']),
            'formatted_discount' => $this->settings->formatMoney($totals['discount_total']),
            'formatted_tax' => $this->settings->formatMoney($totals['tax_total']),
            'formatted_total' => $this->settings->formatMoney($totals['grand_total']),
        ]);
    }

    private function eligibleSubtotalForCoupon($items, Coupon $coupon): float
    {
        $ids = array_map('intval', $coupon->applicable_ids ?? []);
        $sum = 0.0;

        foreach ($items as $item) {
            if (! $item->product) {
                continue;
            }
            $unit = $item->variant ? $item->variant->effectivePrice() : $item->product->effectivePrice();
            if ($coupon->applies_to === 'specific_products' && ! in_array((int) $item->product_id, $ids, true)) {
                continue;
            }
            if ($coupon->applies_to === 'specific_categories' && ! in_array((int) $item->product->primary_category_id, $ids, true)) {
                continue;
            }
            $sum += $unit * $item->quantity;
        }

        return $sum;
    }
}
