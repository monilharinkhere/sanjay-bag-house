<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaymentService
{
    public function __construct(private readonly OrderService $orderService) {}

    public function availableMethodsForAmount(float $subtotal): Collection
    {
        return PaymentMethod::where('is_enabled', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(function (PaymentMethod $m) use ($subtotal) {
                if (! $m->isConfiguredForLiveUse()) {
                    return false;
                }
                if ($m->min_order_amount !== null && $subtotal < (float) $m->min_order_amount) {
                    return false;
                }
                if ($m->max_order_amount !== null && $subtotal > (float) $m->max_order_amount) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    /**
     * Initiate payment flow after order creation. Never fakes online gateway confirmation.
     */
    public function initiatePayment(Order $order, PaymentMethod $method): array
    {
        if ($method->driver === 'cod') {
            PaymentTransaction::create([
                'order_id' => $order->id,
                'payment_method_code' => $method->code,
                'type' => 'charge',
                'status' => 'pending',
                'amount' => $order->grand_total,
                'currency' => $order->currency,
            ]);

            return ['mode' => 'cod', 'redirect_url' => route('checkout.confirmation', $order->order_number)];
        }

        if ($method->driver === 'manual') {
            $order->update(['payment_status' => 'awaiting_verification']);
            PaymentTransaction::create([
                'order_id' => $order->id,
                'payment_method_code' => $method->code,
                'type' => 'manual_record',
                'status' => 'pending',
                'amount' => $order->grand_total,
                'currency' => $order->currency,
            ]);

            return ['mode' => 'manual', 'redirect_url' => route('checkout.confirmation', $order->order_number)];
        }

        if ($method->driver === 'razorpay') {
            $cfg = $method->config ?? [];
            $keyId = $cfg['key_id'] ?? '';
            $keySecret = $cfg['key_secret'] ?? '';
            if (! $keyId || ! $keySecret) {
                throw new RuntimeException('Razorpay credentials are not configured.');
            }

            $resp = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => (int) round(((float) $order->grand_total) * 100),
                    'currency' => strtoupper($order->currency ?: 'INR'),
                    'receipt' => $order->order_number,
                    'notes' => ['order_number' => $order->order_number],
                ]);

            if (! $resp->successful() || empty($resp->json('id'))) {
                throw new RuntimeException('Razorpay order creation failed: '.($resp->json('error.description') ?? 'Gateway unreachable'));
            }

            $rzpOrderId = (string) $resp->json('id');
            PaymentTransaction::create([
                'order_id' => $order->id,
                'payment_method_code' => $method->code,
                'gateway_order_id' => $rzpOrderId,
                'type' => 'charge',
                'status' => 'pending',
                'amount' => $order->grand_total,
                'currency' => $order->currency,
                'gateway_response' => $resp->json(),
            ]);

            return [
                'mode' => 'razorpay',
                'key_id' => $keyId,
                'razorpay_order_id' => $rzpOrderId,
                'amount_paise' => (int) round(((float) $order->grand_total) * 100),
                'currency' => $order->currency,
                'order_number' => $order->order_number,
            ];
        }

        if ($method->driver === 'stripe') {
            $cfg = $method->config ?? [];
            $secretKey = $cfg['secret_key'] ?? '';
            if (! $secretKey) {
                throw new RuntimeException('Stripe secret key is not configured.');
            }

            $resp = Http::withToken($secretKey)
                ->asForm()
                ->timeout(15)
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'mode' => 'payment',
                    'client_reference_id' => $order->order_number,
                    'customer_email' => $order->customer_email,
                    'success_url' => route('checkout.stripe.return', ['order' => $order->order_number]).'?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('checkout.confirmation', $order->order_number),
                    'line_items[0][price_data][currency]' => strtolower($order->currency ?: 'inr'),
                    'line_items[0][price_data][product_data][name]' => "Order {$order->order_number}",
                    'line_items[0][price_data][unit_amount]' => (int) round(((float) $order->grand_total) * 100),
                    'line_items[0][quantity]' => 1,
                ]);

            if (! $resp->successful() || empty($resp->json('url'))) {
                throw new RuntimeException('Stripe session creation failed: '.($resp->json('error.message') ?? 'Gateway unreachable'));
            }

            PaymentTransaction::create([
                'order_id' => $order->id,
                'payment_method_code' => $method->code,
                'gateway_order_id' => (string) $resp->json('id'),
                'type' => 'charge',
                'status' => 'pending',
                'amount' => $order->grand_total,
                'currency' => $order->currency,
                'gateway_response' => $resp->json(),
            ]);

            return ['mode' => 'stripe', 'redirect_url' => (string) $resp->json('url')];
        }

        throw new RuntimeException("Unsupported payment driver: {$method->driver}");
    }

    /**
     * Cryptographically verify Razorpay payment signature on server side.
     */
    public function verifyRazorpaySignature(Order $order, string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        $method = PaymentMethod::where('driver', 'razorpay')->first();
        $secret = $method?->config['key_secret'] ?? '';
        if (! $secret) {
            return false;
        }

        $expected = hash_hmac('sha256', $razorpayOrderId.'|'.$razorpayPaymentId, $secret);
        if (! hash_equals($expected, $signature)) {
            return false;
        }

        $tx = PaymentTransaction::where('order_id', $order->id)->where('gateway_order_id', $razorpayOrderId)->first();
        if (! $tx) {
            return false;
        }

        $tx->update([
            'gateway_payment_id' => $razorpayPaymentId,
            'transaction_reference' => $razorpayPaymentId,
            'status' => 'succeeded',
            'verified_at' => now(),
        ]);

        $order->update(['payment_status' => 'paid']);
        if ($order->status === 'pending') {
            $this->orderService->transitionStatus($order, 'confirmed', 'Razorpay payment cryptographically verified ('.$razorpayPaymentId.')');
        }

        return true;
    }

    /**
     * Verify Razorpay Webhook HMAC-SHA256.
     */
    public function handleRazorpayWebhook(string $rawPayload, string $signature): bool
    {
        $method = PaymentMethod::where('driver', 'razorpay')->first();
        $webhookSecret = $method?->config['webhook_secret'] ?? '';
        if (! $webhookSecret || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $webhookSecret);
        if (! hash_equals($expected, $signature)) {
            return false;
        }

        $payload = json_decode($rawPayload, true);
        if (($payload['event'] ?? '') === 'payment.captured') {
            $entity = $payload['payload']['payment']['entity'] ?? [];
            $rzpOrderId = $entity['order_id'] ?? null;
            $rzpPayId = $entity['id'] ?? null;
            if ($rzpOrderId && $rzpPayId) {
                $tx = PaymentTransaction::where('gateway_order_id', $rzpOrderId)->first();
                if ($tx && $tx->order) {
                    $tx->update(['gateway_payment_id' => $rzpPayId, 'status' => 'succeeded', 'verified_at' => now()]);
                    $tx->order->update(['payment_status' => 'paid']);
                    if ($tx->order->status === 'pending') {
                        $this->orderService->transitionStatus($tx->order, 'confirmed', 'Verified via Razorpay Webhook');
                    }
                }
            }
        }

        return true;
    }

    /**
     * Verify Stripe Webhook signature (t=...,v1=...).
     */
    public function handleStripeWebhook(string $rawPayload, string $sigHeader): bool
    {
        $method = PaymentMethod::where('driver', 'stripe')->first();
        $webhookSecret = $method?->config['webhook_secret'] ?? '';
        if (! $webhookSecret || $sigHeader === '') {
            return false;
        }

        $parts = [];
        foreach (explode(',', $sigHeader) as $segment) {
            [$k, $v] = array_pad(explode('=', trim($segment), 2), 2, '');
            $parts[$k] = $v;
        }

        if (empty($parts['t']) || empty($parts['v1'])) {
            return false;
        }

        if (abs(time() - (int) $parts['t']) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $parts['t'].'.'.$rawPayload, $webhookSecret);
        if (! hash_equals($expected, $parts['v1'])) {
            return false;
        }

        $event = json_decode($rawPayload, true);
        if (($event['type'] ?? '') === 'checkout.session.completed') {
            $session = $event['data']['object'] ?? [];
            if (($session['payment_status'] ?? '') === 'paid') {
                $tx = PaymentTransaction::where('gateway_order_id', $session['id'] ?? '')->first();
                if ($tx && $tx->order) {
                    $tx->update([
                        'gateway_payment_id' => $session['payment_intent'] ?? $session['id'],
                        'status' => 'succeeded',
                        'verified_at' => now(),
                    ]);
                    $tx->order->update(['payment_status' => 'paid']);
                    if ($tx->order->status === 'pending') {
                        $this->orderService->transitionStatus($tx->order, 'confirmed', 'Verified via Stripe Webhook');
                    }
                }
            }
        }

        return true;
    }
}
