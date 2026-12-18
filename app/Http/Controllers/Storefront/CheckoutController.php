<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\SettingsService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(Request $request, CartService $cartService, ShippingService $shipping, PaymentService $payments, SettingsService $settings): View|RedirectResponse
    {
        if (! $settings->get('guest_checkout_enabled', true) && ! $request->user()) {
            return redirect()->route('login')->with('error', 'Please sign in to proceed to checkout.');
        }

        $summary = $cartService->summaryPayload();
        if (empty($summary['items'])) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $addresses = $request->user()
            ? CustomerAddress::where('user_id', $request->user()->id)->orderByDesc('is_default_shipping')->get()
            : collect();

        $defaultAddr = $addresses->first();
        $shipQuote = $shipping->availableRates(
            $summary['subtotal'],
            $summary['weight_grams'],
            'IN',
            (string) ($defaultAddr?->state ?? ''),
            (string) ($defaultAddr?->postal_code ?? ''),
            $summary['coupon_free_shipping']
        );

        $methods = $payments->availableMethodsForAmount($summary['subtotal']);

        return view('storefront.checkout', [
            'summary' => $summary,
            'addresses' => $addresses,
            'defaultAddr' => $defaultAddr,
            'shipQuote' => $shipQuote,
            'paymentMethods' => $methods,
        ]);
    }

    public function placeOrder(Request $request, CartService $cartService, OrderService $orderService, PaymentService $payments, SettingsService $settings): RedirectResponse|JsonResponse
    {
        if (! $settings->get('guest_checkout_enabled', true) && ! $request->user()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_gstin' => ['nullable', 'string', 'max:30'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'shipping_method_id' => ['nullable', 'integer'],
            'payment_method_code' => ['required', 'string', 'exists:payment_methods,code'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
            'marketing_consent' => ['nullable', 'boolean'],
        ]);

        $cart = $cartService->currentCart(false);
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        // Record consented cart contact before conversion (for abandoned-cart recovery if payment fails)
        $cart->update([
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'marketing_consent' => $request->boolean('marketing_consent'),
        ]);

        $shippingAddress = [
            'recipient_name' => $data['customer_name'],
            'phone' => $data['customer_phone'],
            'line1' => $data['line1'],
            'line2' => $data['line2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],
            'country_code' => 'IN',
        ];

        try {
            $order = $orderService->placeOrderFromCart($cart, [
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'customer_gstin' => $data['customer_gstin'] ?? null,
                'shipping_address' => $shippingAddress,
                'billing_address' => $shippingAddress,
                'shipping_method_id' => $data['shipping_method_id'] ?? null,
                'payment_method_code' => $data['payment_method_code'],
                'customer_notes' => $data['customer_notes'] ?? null,
            ], $request->user()?->id, $request->ip());

            session()->push('guest_order_numbers', $order->order_number);

            $method = PaymentMethod::where('code', $data['payment_method_code'])->firstOrFail();
            $gatewayInit = $payments->initiatePayment($order, $method);

            if ($request->wantsJson()) {
                return response()->json($gatewayInit);
            }

            if ($gatewayInit['mode'] === 'razorpay') {
                return redirect()->route('checkout.confirmation', $order->order_number)
                    ->with('razorpay_init', $gatewayInit);
            }

            return redirect()->to($gatewayInit['redirect_url']);
        } catch (RuntimeException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function confirmation(Request $request, string $orderNumber): View
    {
        $order = Order::with(['items', 'timelines'])->where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeOrderView($request, $order);

        $paymentMethod = PaymentMethod::where('code', $order->payment_method_code)->first();

        return view('storefront.checkout-confirmation', [
            'order' => $order,
            'paymentMethod' => $paymentMethod,
        ]);
    }

    public function invoice(Request $request, string $orderNumber): View
    {
        $order = Order::with(['items'])->where('order_number', $orderNumber)->firstOrFail();
        $this->authorizeOrderView($request, $order);

        return view('storefront.invoice', ['order' => $order]);
    }

    public function verifyRazorpay(Request $request, string $orderNumber, PaymentService $payments): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $data = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        $verified = $payments->verifyRazorpaySignature(
            $order,
            $data['razorpay_order_id'],
            $data['razorpay_payment_id'],
            $data['razorpay_signature']
        );

        if (! $verified) {
            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('error', 'Payment signature verification failed. Order remains unpaid.');
        }

        return redirect()->route('checkout.confirmation', $order->order_number)
            ->with('success', 'Payment verified! Your order is confirmed.');
    }

    public function stripeReturn(Request $request, string $orderNumber, OrderService $orderService): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $sessionId = (string) $request->query('session_id', '');
        $method = PaymentMethod::where('driver', 'stripe')->first();
        $secretKey = $method?->config['secret_key'] ?? '';

        if ($sessionId && $secretKey) {
            $resp = Http::withToken($secretKey)->timeout(15)->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");
            if ($resp->successful() && $resp->json('payment_status') === 'paid' && $resp->json('client_reference_id') === $order->order_number) {
                PaymentTransaction::where('order_id', $order->id)->where('gateway_order_id', $sessionId)->update([
                    'gateway_payment_id' => (string) $resp->json('payment_intent'),
                    'status' => 'succeeded',
                    'verified_at' => now(),
                ]);
                $order->update(['payment_status' => 'paid']);
                if ($order->status === 'pending') {
                    $orderService->transitionStatus($order, 'confirmed', 'Stripe Checkout session verified server-side.');
                }

                return redirect()->route('checkout.confirmation', $order->order_number)->with('success', 'Stripe payment verified!');
            }
        }

        return redirect()->route('checkout.confirmation', $order->order_number)
            ->with('error', 'Stripe payment could not be verified yet.');
    }

    public function razorpayWebhook(Request $request, PaymentService $payments): JsonResponse
    {
        $ok = $payments->handleRazorpayWebhook($request->getContent(), (string) $request->header('X-Razorpay-Signature', ''));

        return response()->json(['verified' => $ok], $ok ? 200 : 400);
    }

    public function stripeWebhook(Request $request, PaymentService $payments): JsonResponse
    {
        $ok = $payments->handleStripeWebhook($request->getContent(), (string) $request->header('Stripe-Signature', ''));

        return response()->json(['verified' => $ok], $ok ? 200 : 400);
    }

    private function authorizeOrderView(Request $request, Order $order): void
    {
        $user = $request->user();
        if ($user && ($user->is_admin || $order->user_id === $user->id || $order->customer_email === $user->email)) {
            return;
        }
        $guestOrders = session('guest_order_numbers', []);
        abort_unless(in_array($order->order_number, $guestOrders, true), 403);
    }
}
