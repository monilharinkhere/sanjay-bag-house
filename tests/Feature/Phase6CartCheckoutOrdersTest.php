<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\RbacService;
use Database\Seeders\CoreSystemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6CartCheckoutOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_coupon_atomic_checkout_stock_deduction_and_cancellation_restore(): void
    {
        $this->seed(CoreSystemSeeder::class);

        $product = Product::create([
            'name' => 'Executive Cabin Roller',
            'slug' => 'executive-cabin-roller',
            'sku' => 'SBH-ROL-01',
            'regular_price' => 10000,
            'stock_quantity' => 5,
            'low_stock_threshold' => 2,
            'manage_stock' => true,
            'status' => 'published',
            'visibility' => 'visible',
        ]);

        Coupon::create([
            'code' => 'ATELIER10',
            'name' => '10% Privilege',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 5000,
            'is_active' => true,
        ]);

        // 1. Over-stock cart request is rejected
        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 8])
            ->assertStatus(422);

        // 2. Add 2 units + apply coupon
        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonPath('cart.count', 2);

        $this->postJson('/cart/coupon', ['code' => 'ATELIER10'])
            ->assertOk()
            ->assertJsonPath('cart.discount_total', 2000);

        // 3. Place COD Checkout Order -> stock atomically drops from 5 to 3
        $this->post('/checkout', [
            'customer_name' => 'Rohan Desai',
            'customer_email' => 'rohan@example.com',
            'customer_phone' => '+91 9898012345',
            'line1' => '102 CG Road',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'postal_code' => '380009',
            'payment_method_code' => 'cod',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame(3240.0, (float) $order->tax_total); // 9% CGST + 9% SGST on ₹18,000
        $this->assertSame(21240.0, (float) $order->grand_total);
        $this->assertSame(3, $product->fresh()->stock_quantity);

        // 4. Admin cancels order -> stock restores atomically back to 5!
        $admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/status", [
            'status' => 'cancelled',
            'note' => 'Customer requested cancellation before dispatch',
            'is_customer_visible' => 1,
        ])->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }

    public function test_razorpay_signature_verification_never_fakes_confirmation(): void
    {
        $this->seed(CoreSystemSeeder::class);

        $rzp = PaymentMethod::where('driver', 'razorpay')->firstOrFail();
        $rzp->update([
            'is_enabled' => true,
            'config' => ['key_id' => 'rzp_test_abc', 'key_secret' => 'topsecret_hmac_key'],
        ]);

        $order = Order::create([
            'order_number' => 'SBH-20261201-RZPT1',
            'invoice_number' => 'INV-2026-00099',
            'status' => 'pending',
            'payment_status' => 'pending',
            'shipping_status' => 'unfulfilled',
            'customer_name' => 'Priya Nair',
            'customer_email' => 'priya@example.com',
            'customer_phone' => '9999988888',
            'billing_address' => ['line1' => 'MG Road', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'postal_code' => '400001'],
            'shipping_address' => ['line1' => 'MG Road', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'postal_code' => '400001'],
            'subtotal' => 9500,
            'grand_total' => 9500,
            'payment_method_code' => 'razorpay',
            'payment_method_title' => 'Razorpay',
            'placed_at' => now(),
        ]);

        PaymentTransaction::create([
            'order_id' => $order->id,
            'payment_method_code' => 'razorpay',
            'gateway_order_id' => 'order_RzpLive123',
            'status' => 'pending',
            'amount' => 9500,
            'currency' => 'INR',
        ]);

        $payments = app(PaymentService::class);

        // Tampered signature MUST fail and leave order unpaid
        $this->assertFalse($payments->verifyRazorpaySignature($order, 'order_RzpLive123', 'pay_999', 'forged_sig'));
        $this->assertSame('pending', $order->fresh()->payment_status);

        // Authentic HMAC-SHA256 signature succeeds and marks order paid & confirmed
        $validSig = hash_hmac('sha256', 'order_RzpLive123|pay_999', 'topsecret_hmac_key');
        $this->assertTrue($payments->verifyRazorpaySignature($order, 'order_RzpLive123', 'pay_999', $validSig));
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('confirmed', $order->fresh()->status);
    }
}
