<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ReturnRequest;
use App\Models\ShippingMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly InventoryService $inventory,
        private readonly CartService $cartService,
        private readonly ShippingService $shippingService,
        private readonly NotificationService $notifications
    ) {}

    public function generateOrderNumber(): string
    {
        $prefix = rtrim(strtoupper((string) $this->settings->get('order_prefix', 'SBH')), '-');

        return $prefix.'-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    public function generateInvoiceNumber(): string
    {
        $prefix = rtrim(strtoupper((string) $this->settings->get('invoice_prefix', 'INV')), '-');
        $nextSeq = Order::whereNotNull('invoice_number')->count() + 1;

        return sprintf('%s-%05d', $prefix, $nextSeq);
    }

    /**
     * Atomically place an order from the active shopping cart inside a DB transaction.
     */
    public function placeOrderFromCart(Cart $cart, array $checkoutData, ?int $userId = null, ?string $ipAddress = null): Order
    {
        $cart->loadMissing(['items.product', 'items.variant']);
        if ($cart->items->isEmpty()) {
            throw new RuntimeException('Your shopping bag is empty.');
        }

        $paymentMethod = PaymentMethod::where('code', $checkoutData['payment_method_code'])
            ->where('is_enabled', true)
            ->firstOrFail();

        if (! $paymentMethod->isConfiguredForLiveUse()) {
            throw new RuntimeException('Selected payment method is not configured.');
        }

        $shippingAddr = $checkoutData['shipping_address'];
        $billingAddr = $checkoutData['billing_address'] ?? $shippingAddr;

        // Evaluate shipping method & serviceability
        $preliminary = $this->cartService->calculateTotals($cart, (string) ($shippingAddr['state'] ?? ''), null, $checkoutData['customer_email']);
        $shipQuote = $this->shippingService->availableRates(
            $preliminary['subtotal'],
            $preliminary['weight_grams'],
            (string) ($shippingAddr['country_code'] ?? 'IN'),
            (string) ($shippingAddr['state'] ?? ''),
            (string) ($shippingAddr['postal_code'] ?? ''),
            $preliminary['coupon_free_shipping']
        );

        if (! $shipQuote['serviceable']) {
            throw new RuntimeException($shipQuote['message'] ?? 'Address is not serviceable.');
        }

        $selectedRate = collect($shipQuote['rates'])->firstWhere('id', $checkoutData['shipping_method_id'] ?? null)
            ?? collect($shipQuote['rates'])->first();

        $shippingCost = (float) ($selectedRate['cost'] ?? 0.0);
        $paymentFee = (float) ($paymentMethod->extra_fee ?? 0.0);

        $totals = $this->cartService->calculateTotals(
            $cart,
            (string) ($shippingAddr['state'] ?? ''),
            null,
            $checkoutData['customer_email'],
            $shippingCost,
            $paymentFee
        );

        return DB::transaction(function () use ($cart, $checkoutData, $paymentMethod, $selectedRate, $shippingAddr, $billingAddr, $totals, $userId, $ipAddress) {
            $initialStatus = $paymentMethod->driver === 'cod' ? 'confirmed' : 'pending';

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => $userId,
                'status' => $initialStatus,
                'payment_status' => 'pending',
                'shipping_status' => 'unfulfilled',
                'customer_name' => $checkoutData['customer_name'],
                'customer_email' => $checkoutData['customer_email'],
                'customer_phone' => $checkoutData['customer_phone'],
                'customer_gstin' => $checkoutData['customer_gstin'] ?? null,
                'billing_address' => $billingAddr,
                'shipping_address' => $shippingAddr,
                'currency' => (string) $this->settings->get('currency_code', 'INR'),
                'subtotal' => $totals['subtotal'],
                'discount_total' => $totals['discount_total'],
                'coupon_code' => $totals['coupon_code'],
                'shipping_method_id' => $selectedRate['id'] ?? null,
                'shipping_method_name' => $selectedRate['name'] ?? 'Standard Delivery',
                'shipping_total' => $totals['shipping_total'],
                'payment_fee' => $totals['payment_fee'],
                'tax_total' => $totals['tax_total'],
                'tax_breakdown' => $totals['tax_breakdown'],
                'grand_total' => $totals['grand_total'],
                'payment_method_code' => $paymentMethod->code,
                'payment_method_title' => $paymentMethod->display_name,
                'estimated_delivery_date' => now()->addDays((int) ($selectedRate['estimated_days_max'] ?? 5))->toDateString(),
                'customer_notes' => $checkoutData['customer_notes'] ?? null,
                'placed_at' => now(),
                'confirmed_at' => $initialStatus === 'confirmed' ? now() : null,
                'ip_address' => $ipAddress,
            ]);

            foreach ($cart->items as $ci) {
                $product = $ci->product;
                $variant = $ci->variant;
                $unitPrice = $variant ? $variant->effectivePrice() : $product->effectivePrice();
                $lineTotal = round($unitPrice * $ci->quantity, 2);
                $taxRate = (float) ($totals['tax_rate'] ?? 0);
                $lineTax = $taxRate > 0 ? round($lineTotal - ($lineTotal / (1 + ($taxRate / 100))), 2) : 0.0;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant?->name,
                    'sku' => $variant?->sku ?: $product->sku,
                    'hsn_code' => $product->hsn_code,
                    'options' => $variant?->option_values,
                    'image_path' => $product->primaryImageUrl(),
                    'quantity' => $ci->quantity,
                    'unit_price' => $unitPrice,
                    'cost_price' => $variant?->cost_price ?? $product->cost_price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $lineTax,
                    'line_total' => $lineTotal,
                ]);

                $product->increment('sales_count', $ci->quantity);
            }

            // Atomic locked stock deduction — throws RuntimeException & rolls back transaction if insufficient
            $this->inventory->deductForOrder($order->fresh('items'));

            if ($totals['coupon_code']) {
                Coupon::whereRaw('UPPER(code) = ?', [strtoupper($totals['coupon_code'])])->increment('used_count');
            }

            $order->timelines()->create([
                'status_from' => null,
                'status_to' => $initialStatus,
                'title' => 'Order Placed ('.$paymentMethod->display_name.')',
                'note' => 'Order received and inventory reserved.',
                'is_customer_visible' => true,
            ]);

            $cart->items()->delete();
            $cart->update(['converted_order_id' => $order->id, 'coupon_code' => null]);

            $this->notifications->notifyOrderEvent(
                'order_placed',
                $order,
                "New Order {$order->order_number}",
                "{$order->customer_name} placed an order totaling ".$this->settings->formatMoney((float) $order->grand_total),
                'success'
            );

            return $order->fresh(['items', 'timelines']);
        });
    }

    /**
     * Transition an order across all 11 lifecycle statuses with automatic stock restoration on cancellation/return.
     */
    public function transitionStatus(Order $order, string $newStatus, ?string $note = null, bool $customerVisible = true, ?int $actorId = null): Order
    {
        if (! array_key_exists($newStatus, Order::STATUSES)) {
            throw new RuntimeException("Invalid order status: {$newStatus}");
        }

        return DB::transaction(function () use ($order, $newStatus, $note, $customerVisible, $actorId) {
            $oldStatus = $order->status;
            $updates = ['status' => $newStatus];

            if ($newStatus === 'confirmed' && ! $order->confirmed_at) {
                $updates['confirmed_at'] = now();
            }
            if ($newStatus === 'shipped') {
                $updates['shipping_status'] = 'shipped';
                $updates['shipped_at'] = $order->shipped_at ?: now();
            }
            if ($newStatus === 'out_for_delivery') {
                $updates['shipping_status'] = 'out_for_delivery';
            }
            if ($newStatus === 'delivered') {
                $updates['shipping_status'] = 'delivered';
                $updates['delivered_at'] = $order->delivered_at ?: now();
                if ($order->payment_method_code === 'cod' && $order->payment_status === 'pending') {
                    $updates['payment_status'] = 'paid';
                }
            }
            if ($newStatus === 'cancelled') {
                $updates['cancelled_at'] = now();
                $updates['cancellation_reason'] = $note;
            }
            if ($newStatus === 'refunded') {
                $updates['payment_status'] = 'refunded';
                $updates['refunded_total'] = $order->grand_total;
            }

            $order->update($updates);

            if (in_array($newStatus, ['cancelled', 'returned', 'refunded'], true)) {
                $this->inventory->restoreForOrder(
                    $order,
                    $newStatus === 'cancelled' ? 'cancellation_restore' : 'return_restore',
                    "Stock restored upon order status: {$newStatus}"
                );
            }

            $label = Order::STATUSES[$newStatus];
            $order->timelines()->create([
                'created_by' => $actorId,
                'status_from' => $oldStatus,
                'status_to' => $newStatus,
                'title' => "Order status updated to {$label}",
                'note' => $note,
                'is_customer_visible' => $customerVisible,
            ]);

            $this->notifications->notifyOrderEvent(
                $newStatus === 'cancelled' ? 'order_cancelled' : 'order_status_changed',
                $order,
                "Order {$order->order_number}: {$label}",
                $note ?: "Order {$order->order_number} moved from {$oldStatus} to {$label}."
            );

            return $order->fresh(['items', 'timelines']);
        });
    }

    /**
     * Create a manual order from Admin Panel (telephone / boutique concierge).
     */
    public function createManualOrder(array $data, array $lineItems, ?int $adminId = null): Order
    {
        return DB::transaction(function () use ($data, $lineItems, $adminId) {
            $subtotal = 0.0;
            $preparedLines = [];

            foreach ($lineItems as $row) {
                $product = Product::findOrFail($row['product_id']);
                $variant = ! empty($row['variant_id']) ? ProductVariant::find($row['variant_id']) : null;
                $qty = max(1, (int) $row['quantity']);
                $unit = isset($row['unit_price']) && $row['unit_price'] !== '' ? (float) $row['unit_price'] : ($variant ? $variant->effectivePrice() : $product->effectivePrice());
                $lineTotal = round($unit * $qty, 2);
                $subtotal += $lineTotal;
                $preparedLines[] = compact('product', 'variant', 'qty', 'unit', 'lineTotal');
            }

            $shippingTotal = (float) ($data['shipping_total'] ?? 0);
            $discountTotal = (float) ($data['discount_total'] ?? 0);
            $grandTotal = max(0, round($subtotal - $discountTotal + $shippingTotal, 2));

            $addr = [
                'recipient_name' => $data['customer_name'],
                'phone' => $data['customer_phone'],
                'line1' => $data['line1'],
                'city' => $data['city'],
                'state' => $data['state'],
                'postal_code' => $data['postal_code'],
                'country_code' => 'IN',
            ];

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'status' => $data['status'] ?? 'confirmed',
                'payment_status' => $data['payment_status'] ?? 'paid',
                'shipping_status' => 'unfulfilled',
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'billing_address' => $addr,
                'shipping_address' => $addr,
                'currency' => (string) $this->settings->get('currency_code', 'INR'),
                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'shipping_total' => $shippingTotal,
                'grand_total' => $grandTotal,
                'payment_method_code' => $data['payment_method_code'] ?? 'manual_bank',
                'payment_method_title' => 'Concierge Manual Order',
                'internal_notes' => $data['internal_notes'] ?? null,
                'placed_at' => now(),
                'confirmed_at' => now(),
            ]);

            foreach ($preparedLines as $pl) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $pl['product']->id,
                    'product_variant_id' => $pl['variant']?->id,
                    'product_name' => $pl['product']->name,
                    'variant_name' => $pl['variant']?->name,
                    'sku' => $pl['variant']?->sku ?: $pl['product']->sku,
                    'hsn_code' => $pl['product']->hsn_code,
                    'quantity' => $pl['qty'],
                    'unit_price' => $pl['unit'],
                    'line_total' => $pl['lineTotal'],
                ]);
            }

            $this->inventory->deductForOrder($order->fresh('items'));

            $order->timelines()->create([
                'created_by' => $adminId,
                'status_to' => $order->status,
                'title' => 'Manual Order Created by Administrator',
                'is_customer_visible' => true,
            ]);

            return $order;
        });
    }

    public function processReturn(ReturnRequest $ret, string $status, float $refundAmount, bool $restock, ?string $adminNotes = null, ?int $adminId = null): void
    {
        DB::transaction(function () use ($ret, $status, $refundAmount, $restock, $adminNotes, $adminId) {
            $order = $ret->order;
            $ret->update([
                'status' => $status,
                'refund_amount' => $refundAmount,
                'restock_items' => $restock,
                'admin_notes' => $adminNotes,
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            if (in_array($status, ['received', 'refunded'], true) && $restock && ! $ret->items_restocked) {
                $this->inventory->restoreForOrder($order, 'return_restore', "Return {$ret->return_number} restocked");
                $ret->update(['items_restocked' => true]);
            }

            if ($status === 'refunded') {
                $this->transitionStatus($order, 'refunded', "Return {$ret->return_number} refunded", true, $adminId);
            } elseif ($status === 'received') {
                $this->transitionStatus($order, 'returned', "Return {$ret->return_number} received at warehouse", true, $adminId);
            }
        });
    }
}
