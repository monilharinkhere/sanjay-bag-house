<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->string('invoice_number', 50)->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('pending')->index();
            // pending, confirmed, processing, packed, shipped, out_for_delivery, delivered, cancelled, return_requested, returned, refunded
            $table->string('payment_status', 30)->default('pending')->index();
            // pending, awaiting_verification, paid, partially_refunded, refunded, failed
            $table->string('shipping_status', 30)->default('unfulfilled')->index();
            $table->string('customer_name');
            $table->string('customer_email')->index();
            $table->string('customer_phone', 30);
            $table->string('customer_gstin', 30)->nullable();
            $table->json('billing_address');
            $table->json('shipping_address');
            $table->string('currency', 10)->default('INR');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->string('coupon_code', 50)->nullable()->index();
            $table->foreignId('shipping_method_id')->nullable()->constrained('shipping_methods')->nullOnDelete();
            $table->string('shipping_method_name')->nullable();
            $table->decimal('shipping_total', 12, 2)->default(0);
            $table->decimal('payment_fee', 12, 2)->default(0);
            $table->decimal('tax_total', 12, 2)->default(0);
            $table->json('tax_breakdown')->nullable();
            $table->decimal('grand_total', 12, 2)->default(0)->index();
            $table->decimal('refunded_total', 12, 2)->default(0);
            $table->string('payment_method_code', 40)->index();
            $table->string('payment_method_title');
            $table->string('courier_name', 100)->nullable();
            $table->string('tracking_number', 120)->nullable()->index();
            $table->string('tracking_url')->nullable();
            $table->date('estimated_delivery_date')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->boolean('stock_deducted')->default(false);
            $table->boolean('stock_restored')->default(false);
            $table->timestamp('placed_at')->nullable()->index();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->string('sku', 80);
            $table->string('hsn_code', 24)->nullable();
            $table->json('options')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('returned_quantity')->default(0);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('cost_price', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('order_timelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_from', 30)->nullable();
            $table->string('status_to', 30)->nullable();
            $table->string('title');
            $table->text('note')->nullable();
            $table->boolean('is_customer_visible')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('payment_method_code', 40)->index();
            $table->string('transaction_reference', 120)->nullable()->index();
            $table->string('gateway_order_id', 120)->nullable()->index();
            $table->string('gateway_payment_id', 120)->nullable()->index();
            $table->string('type', 24)->default('charge'); // charge, manual_record, refund, webhook
            $table->string('status', 24)->default('pending')->index(); // pending, succeeded, failed, refunded
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->json('gateway_response')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('return_requests', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 50)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('requested')->index(); // requested, approved, received, refunded, rejected
            $table->string('reason');
            $table->text('customer_explanation')->nullable();
            $table->json('items')->nullable();
            $table->string('resolution_type', 24)->default('refund'); // refund, replacement, store_credit
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->boolean('restock_items')->default(true);
            $table->boolean('items_restocked')->default(false);
            $table->text('admin_notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_requests');
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('order_timelines');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
