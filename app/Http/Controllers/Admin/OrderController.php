<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Services\AuditLogService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->string('q');
                $q->where(fn ($sq) => $sq->where('order_number', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('customer_email', 'like', "%{$s}%")
                    ->orWhere('tracking_number', 'like', "%{$s}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->string('payment_status')))
            ->latest();

        $returns = ReturnRequest::with('order')->whereIn('status', ['requested', 'approved'])->latest()->get();

        return view('admin.orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'statuses' => Order::STATUSES,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
            'pendingReturns' => $returns,
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku', 'regular_price', 'sale_price', 'stock_quantity']),
        ]);
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'line1' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string'],
            'payment_status' => ['required', 'string'],
            'payment_method_code' => ['required', 'string'],
            'shipping_total' => ['nullable', 'numeric', 'min:0'],
            'discount_total' => ['nullable', 'numeric', 'min:0'],
            'internal_notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $order = $orderService->createManualOrder($data, $data['items'], $request->user()?->id);
        AuditLogService::log('order.manual_created', 'orders', "Created manual order {$order->order_number}", $order);

        return redirect()->route('admin.orders.show', $order)->with('success', "Manual order {$order->order_number} created.");
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'timelines.creator', 'transactions', 'returnRequests']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:500'],
            'is_customer_visible' => ['nullable', 'boolean'],
        ]);

        $orderService->transitionStatus(
            $order,
            $data['status'],
            $data['note'] ?? null,
            $request->boolean('is_customer_visible', true),
            $request->user()?->id
        );

        AuditLogService::log('order.status_updated', 'orders', "Updated {$order->order_number} to {$data['status']}", $order);

        return back()->with('success', "Order status updated to ".(Order::STATUSES[$data['status']] ?? $data['status']).'.');
    }

    public function updateTracking(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'tracking_url' => ['nullable', 'string', 'max:255'],
            'estimated_delivery_date' => ['nullable', 'date'],
        ]);

        $order->update($data);
        $order->timelines()->create([
            'created_by' => $request->user()?->id,
            'status_from' => $order->status,
            'status_to' => $order->status,
            'title' => 'Tracking Details Updated',
            'note' => trim(($data['courier_name'] ?? '').' AWB: '.($data['tracking_number'] ?? '')),
            'is_customer_visible' => true,
        ]);

        return back()->with('success', 'Shipment tracking details saved.');
    }

    public function recordPayment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_status' => ['required', 'string'],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        PaymentTransaction::create([
            'order_id' => $order->id,
            'payment_method_code' => $order->payment_method_code,
            'transaction_reference' => $data['transaction_reference'] ?? null,
            'type' => 'manual_record',
            'status' => $data['payment_status'] === 'paid' ? 'succeeded' : 'pending',
            'amount' => $data['amount'],
            'currency' => $order->currency,
            'verified_at' => $data['payment_status'] === 'paid' ? now() : null,
            'recorded_by' => $request->user()?->id,
        ]);

        $order->update(['payment_status' => $data['payment_status']]);
        AuditLogService::log('order.payment_recorded', 'orders', "Recorded payment status {$data['payment_status']} on {$order->order_number}", $order);

        return back()->with('success', 'Payment status & transaction log updated.');
    }

    public function addNote(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
            'is_customer_visible' => ['nullable', 'boolean'],
        ]);

        if (! $request->boolean('is_customer_visible')) {
            $order->update(['internal_notes' => trim(($order->internal_notes ? $order->internal_notes."\n" : '').$data['note'])]);
        }

        $order->timelines()->create([
            'created_by' => $request->user()?->id,
            'status_from' => $order->status,
            'status_to' => $order->status,
            'title' => $request->boolean('is_customer_visible') ? 'Concierge Update' : 'Internal Staff Note',
            'note' => $data['note'],
            'is_customer_visible' => $request->boolean('is_customer_visible'),
        ]);

        return back()->with('success', 'Order note added.');
    }

    public function bulkAction(Request $request, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'order_ids' => ['required', 'array', 'min:1'],
            'order_ids.*' => ['integer', 'exists:orders,id'],
            'status' => ['required', 'string'],
        ]);

        $orders = Order::whereIn('id', $data['order_ids'])->get();
        foreach ($orders as $order) {
            $orderService->transitionStatus($order, $data['status'], 'Bulk status transition', true, $request->user()?->id);
        }

        return back()->with('success', 'Updated '.$orders->count().' order(s).');
    }

    public function packingSlip(Order $order): View
    {
        $order->load('items');

        return view('admin.orders.packing-slip', ['order' => $order]);
    }

    public function processReturn(Request $request, ReturnRequest $returnRequest, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,received,refunded,rejected'],
            'refund_amount' => ['required', 'numeric', 'min:0'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $orderService->processReturn(
            $returnRequest,
            $data['status'],
            (float) $data['refund_amount'],
            $request->boolean('restock_items', true),
            $data['admin_notes'] ?? null,
            $request->user()?->id
        );

        return back()->with('success', "Return {$returnRequest->return_number} updated to {$data['status']}.");
    }

    public function exportCsv(): StreamedResponse
    {
        $orders = Order::orderByDesc('id')->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order #', 'Invoice #', 'Customer', 'Email', 'Phone', 'Status', 'Payment Status', 'Method', 'Subtotal', 'Discount', 'Shipping', 'Tax', 'Grand Total', 'Placed At']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number,
                    $o->invoice_number,
                    $o->customer_name,
                    $o->customer_email,
                    $o->customer_phone,
                    $o->status,
                    $o->payment_status,
                    $o->payment_method_code,
                    $o->subtotal,
                    $o->discount_total,
                    $o->shipping_total,
                    $o->tax_total,
                    $o->grand_total,
                    $o->placed_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'orders-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
