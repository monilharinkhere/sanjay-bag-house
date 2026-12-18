<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        return view('storefront.cart', [
            'cartSummary' => $cartService->summaryPayload(),
        ]);
    }

    public function json(CartService $cartService): JsonResponse
    {
        return response()->json($cartService->summaryPayload());
    }

    public function addItem(Request $request, CartService $cartService): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        try {
            $cart = $cartService->addItem(
                (int) $data['product_id'],
                (int) ($data['quantity'] ?? 1),
                ! empty($data['product_variant_id']) ? (int) $data['product_variant_id'] : null
            );

            return response()->json([
                'message' => 'Added to your shopping bag.',
                'cart' => $cartService->summaryPayload($cart),
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function updateItem(Request $request, int $item, CartService $cartService): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:50']]);

        try {
            $cart = $cartService->updateQuantity($item, (int) $data['quantity']);

            return response()->json(['cart' => $cartService->summaryPayload($cart)]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function removeItem(int $item, CartService $cartService): JsonResponse
    {
        $cart = $cartService->removeItem($item);

        return response()->json(['cart' => $cartService->summaryPayload($cart)]);
    }

    public function applyCoupon(Request $request, CartService $cartService): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);

        try {
            $coupon = $cartService->applyCoupon($data['code']);

            return response()->json([
                'message' => "Privilege code '{$coupon->code}' applied.",
                'cart' => $cartService->summaryPayload(),
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function removeCoupon(CartService $cartService): JsonResponse
    {
        $cartService->removeCoupon();

        return response()->json(['cart' => $cartService->summaryPayload()]);
    }

    public function shippingEstimate(Request $request, CartService $cartService, ShippingService $shipping): JsonResponse
    {
        $totals = $cartService->calculateTotals(null, (string) $request->query('state', ''));
        $quote = $shipping->availableRates(
            $totals['subtotal'],
            $totals['weight_grams'],
            (string) $request->query('country', 'IN'),
            (string) $request->query('state', ''),
            (string) $request->query('postal_code', ''),
            $totals['coupon_free_shipping']
        );

        return response()->json($quote);
    }
}
