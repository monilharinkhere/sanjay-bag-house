<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'methods' => PaymentMethod::orderBy('sort_order')->get(),
            'transactions' => PaymentTransaction::with('order')->latest()->limit(25)->get(),
        ]);
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'extra_fee' => ['nullable', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_order_amount' => ['nullable', 'numeric', 'min:0'],
            'key_id' => ['nullable', 'string'],
            'key_secret' => ['nullable', 'string'],
            'publishable_key' => ['nullable', 'string'],
            'secret_key' => ['nullable', 'string'],
            'webhook_secret' => ['nullable', 'string'],
        ]);

        $cfg = $paymentMethod->config ?? [];
        foreach (['key_id', 'key_secret', 'publishable_key', 'secret_key', 'webhook_secret'] as $ck) {
            if (! empty($data[$ck]) && $data[$ck] !== '••••••••') {
                $cfg[$ck] = trim($data[$ck]);
            }
        }

        $paymentMethod->update([
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'instructions' => $data['instructions'] ?? null,
            'is_enabled' => $request->boolean('is_enabled'),
            'is_sandbox' => $request->boolean('is_sandbox'),
            'extra_fee' => (float) ($data['extra_fee'] ?? 0),
            'min_order_amount' => $data['min_order_amount'] ?? null,
            'max_order_amount' => $data['max_order_amount'] ?? null,
            'config' => $cfg,
        ]);

        AuditLogService::log('payment_gateway.updated', 'payments', "Updated payment gateway {$paymentMethod->name}", $paymentMethod);

        return back()->with('success', "Gateway '{$paymentMethod->display_name}' configuration saved.");
    }
}
