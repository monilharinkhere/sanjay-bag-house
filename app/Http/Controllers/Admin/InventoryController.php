<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\AuditLogService;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $query = Product::with(['variants', 'primaryCategory'])->orderBy('stock_quantity');

        if ($filter === 'low') {
            $query->where('manage_stock', true)->where('stock_quantity', '>', 0)->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
        } elseif ($filter === 'out') {
            $query->where('manage_stock', true)->where('stock_quantity', '<=', 0);
        }

        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(fn ($s) => $s->where('name', 'like', $q)->orWhere('sku', 'like', $q));
        }

        $products = $query->paginate(20)->withQueryString();
        $movements = InventoryMovement::with(['product', 'variant', 'creator'])->latest('created_at')->limit(25)->get();

        $summary = [
            'total_skus' => Product::count(),
            'total_units' => (int) Product::where('manage_stock', true)->sum('stock_quantity'),
            'low_stock' => Product::where('manage_stock', true)->where('stock_quantity', '>', 0)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
            'out_of_stock' => Product::where('manage_stock', true)->where('stock_quantity', '<=', 0)->count(),
        ];

        return view('admin.inventory.index', compact('products', 'movements', 'summary', 'filter'));
    }

    public function adjust(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'mode' => ['required', 'in:delta,set'],
            'quantity' => ['required', 'integer'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $variant = ! empty($data['product_variant_id']) ? ProductVariant::findOrFail($data['product_variant_id']) : null;

        $movement = $inventory->adjustStock(
            $product,
            (int) $data['quantity'],
            $data['mode'],
            'adjustment',
            $variant,
            $data['reason'] ?: 'Manual admin stock adjustment'
        );

        AuditLogService::log('inventory.adjusted', 'inventory', "Adjusted stock for {$product->sku} ({$movement->quantity_before} -> {$movement->quantity_after})", $product);

        return back()->with('success', "Inventory updated for {$product->name} ({$movement->quantity_before} → {$movement->quantity_after}).");
    }

    public function bulkUpdate(Request $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'stocks' => ['required', 'array'],
            'stocks.*' => ['integer', 'min:0'],
        ]);

        $updated = 0;
        foreach ($data['stocks'] as $productId => $qty) {
            $product = Product::find($productId);
            if ($product && $product->product_type === 'simple' && (int) $product->stock_quantity !== (int) $qty) {
                $inventory->adjustStock($product, (int) $qty, 'set', 'bulk_update', null, 'Bulk stock table update');
                $updated++;
            }
        }

        AuditLogService::log('inventory.bulk_updated', 'inventory', "Bulk updated stock on {$updated} products");

        return back()->with('success', "Bulk updated stock levels across {$updated} SKU(s).");
    }

    public function export(): StreamedResponse
    {
        $products = Product::with('variants')->orderBy('sku')->get();

        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['SKU', 'Product', 'Variant', 'Stock Quantity', 'Reserved', 'Low Threshold', 'Status', 'Regular Price']);
            foreach ($products as $p) {
                if ($p->variants->isNotEmpty()) {
                    foreach ($p->variants as $v) {
                        fputcsv($out, [$v->sku, $p->name, $v->name, $v->stock_quantity, $v->reserved_quantity, $v->low_stock_threshold, $v->isInStock() ? 'in_stock' : 'out_of_stock', $v->regular_price]);
                    }
                } else {
                    fputcsv($out, [$p->sku, $p->name, 'Simple', $p->stock_quantity, $p->reserved_quantity, $p->low_stock_threshold, $p->stock_status, $p->regular_price]);
                }
            }
            fclose($out);
        }, 'inventory-report-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }
}
