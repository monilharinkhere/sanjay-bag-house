<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    public function adjustStock(
        Product $product,
        int $deltaOrExact,
        string $mode = 'delta', // delta | set
        string $type = 'adjustment',
        ?ProductVariant $variant = null,
        ?string $reason = null,
        ?string $reference = null,
        ?int $orderId = null
    ): InventoryMovement {
        return DB::transaction(function () use ($product, $deltaOrExact, $mode, $type, $variant, $reason, $reference, $orderId) {
            if ($variant) {
                $lockedVariant = ProductVariant::whereKey($variant->id)->lockForUpdate()->firstOrFail();
                $before = (int) $lockedVariant->stock_quantity;
                $after = $mode === 'set' ? max(0, $deltaOrExact) : max(0, $before + $deltaOrExact);
                $change = $after - $before;

                $lockedVariant->update(['stock_quantity' => $after]);

                // Sync parent aggregate stock
                $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
                $totalVariantStock = (int) ProductVariant::where('product_id', $lockedProduct->id)->where('is_active', true)->sum('stock_quantity');
                $lockedProduct->update([
                    'stock_quantity' => $totalVariantStock,
                    'stock_status' => $totalVariantStock > 0 || $lockedProduct->allow_backorders ? 'in_stock' : 'out_of_stock',
                ]);
                $this->checkAlerts($lockedProduct);
            } else {
                $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
                $before = (int) $lockedProduct->stock_quantity;
                $after = $mode === 'set' ? max(0, $deltaOrExact) : max(0, $before + $deltaOrExact);
                $change = $after - $before;

                $lockedProduct->update([
                    'stock_quantity' => $after,
                    'stock_status' => $after > 0 || $lockedProduct->allow_backorders ? 'in_stock' : 'out_of_stock',
                ]);
                $this->checkAlerts($lockedProduct);
            }

            return InventoryMovement::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'order_id' => $orderId,
                'created_by' => Auth::id(),
                'type' => $type,
                'quantity_change' => $change,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reason' => $reason ?: 'Inventory update',
                'reference' => $reference,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Atomically validate and deduct stock for an order inside a transaction to prevent overselling.
     */
    public function deductForOrder(Order $order): void
    {
        if ($order->stock_deducted) {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->loadMissing('items');

            foreach ($order->items as $item) {
                if (! $item->product_id) {
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if (! $product || ! $product->manage_stock) {
                    continue;
                }

                if ($item->product_variant_id) {
                    $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first();
                    if ($variant) {
                        $available = (int) $variant->stock_quantity - (int) $variant->reserved_quantity;
                        if (! $product->allow_backorders && $available < $item->quantity) {
                            throw new RuntimeException("Insufficient stock for {$product->name} ({$variant->name}). Only {$available} available.");
                        }
                        $before = (int) $variant->stock_quantity;
                        $after = max(0, $before - $item->quantity);
                        $variant->update(['stock_quantity' => $after]);

                        InventoryMovement::create([
                            'product_id' => $product->id,
                            'product_variant_id' => $variant->id,
                            'order_id' => $order->id,
                            'created_by' => Auth::id(),
                            'type' => 'sale',
                            'quantity_change' => -1 * $item->quantity,
                            'quantity_before' => $before,
                            'quantity_after' => $after,
                            'reason' => 'Order placed',
                            'reference' => $order->order_number,
                            'created_at' => now(),
                        ]);

                        $total = (int) ProductVariant::where('product_id', $product->id)->where('is_active', true)->sum('stock_quantity');
                        $product->update([
                            'stock_quantity' => $total,
                            'stock_status' => $total > 0 || $product->allow_backorders ? 'in_stock' : 'out_of_stock',
                            'sales_count' => (int) $product->sales_count + $item->quantity,
                        ]);
                        $this->checkAlerts($product);

                        continue;
                    }
                }

                $available = (int) $product->stock_quantity - (int) $product->reserved_quantity;
                if (! $product->allow_backorders && $available < $item->quantity) {
                    throw new RuntimeException("Insufficient stock for {$product->name}. Only {$available} unit(s) remaining.");
                }

                $before = (int) $product->stock_quantity;
                $after = max(0, $before - $item->quantity);

                $product->update([
                    'stock_quantity' => $after,
                    'stock_status' => $after > 0 || $product->allow_backorders ? 'in_stock' : 'out_of_stock',
                    'sales_count' => (int) $product->sales_count + $item->quantity,
                ]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'created_by' => Auth::id(),
                    'type' => 'sale',
                    'quantity_change' => -1 * $item->quantity,
                    'quantity_before' => $before,
                    'quantity_after' => $after,
                    'reason' => 'Order placed',
                    'reference' => $order->order_number,
                    'created_at' => now(),
                ]);

                $this->checkAlerts($product);
            }

            $order->update(['stock_deducted' => true, 'stock_restored' => false]);
        });
    }

    public function restoreForOrder(Order $order, string $type = 'cancellation_restore', string $reason = 'Order cancelled'): void
    {
        if (! $order->stock_deducted || $order->stock_restored) {
            return;
        }

        DB::transaction(function () use ($order, $type, $reason) {
            $order->loadMissing('items');

            foreach ($order->items as $item) {
                if (! $item->product_id) {
                    continue;
                }
                $product = Product::find($item->product_id);
                if (! $product || ! $product->manage_stock) {
                    continue;
                }
                $variant = $item->product_variant_id ? ProductVariant::find($item->product_variant_id) : null;
                $this->adjustStock(
                    $product,
                    (int) $item->quantity,
                    'delta',
                    $type,
                    $variant,
                    $reason,
                    $order->order_number,
                    $order->id
                );
            }

            $order->update(['stock_restored' => true]);
        });
    }

    private function checkAlerts(Product $product): void
    {
        if (! $product->manage_stock) {
            return;
        }

        if ($product->stock_quantity <= 0) {
            SystemNotification::create([
                'audience' => 'admin',
                'event_type' => 'out_of_stock',
                'title' => 'Out of Stock: '.$product->name,
                'message' => "{$product->name} ({$product->sku}) is now out of stock.",
                'action_url' => '/admin/inventory',
                'severity' => 'critical',
                'created_at' => now(),
            ]);
        } elseif ($product->stock_quantity <= $product->low_stock_threshold) {
            SystemNotification::create([
                'audience' => 'admin',
                'event_type' => 'low_stock',
                'title' => 'Low Stock Alert: '.$product->name,
                'message' => "{$product->name} ({$product->sku}) has only {$product->stock_quantity} unit(s) remaining.",
                'action_url' => '/admin/inventory',
                'severity' => 'warning',
                'created_at' => now(),
            ]);
        }
    }
}
