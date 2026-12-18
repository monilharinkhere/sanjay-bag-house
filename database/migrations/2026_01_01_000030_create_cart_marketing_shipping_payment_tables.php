<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 120)->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('coupon_code', 50)->nullable();
            $table->string('customer_email')->nullable()->index();
            $table->string('customer_name')->nullable();
            $table->boolean('marketing_consent')->default(false);
            $table->string('currency', 10)->default('INR');
            $table->timestamp('abandoned_notified_at')->nullable();
            $table->unsignedBigInteger('converted_order_id')->nullable();
            $table->timestamp('last_activity_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->json('options')->nullable();
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_id', 120)->nullable()->index();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type', 24)->default('percentage'); // percentage, fixed_amount, free_shipping
            $table->decimal('value', 12, 2)->default(0);
            $table->decimal('max_discount_amount', 12, 2)->nullable();
            $table->decimal('min_order_amount', 12, 2)->default(0);
            $table->string('applies_to', 30)->default('all'); // all, specific_products, specific_categories
            $table->json('applicable_ids')->nullable();
            $table->unsignedInteger('usage_limit_total')->nullable();
            $table->unsignedInteger('usage_limit_per_customer')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('flash_sales', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('discount_type', 24)->default('percentage'); // percentage, fixed_amount
            $table->decimal('discount_value', 12, 2)->default(10);
            $table->json('product_ids')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('show_countdown')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('promotional_banners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('placement', 40)->default('announcement_bar')->index(); // announcement_bar, shop_top, cart_drawer, checkout_banner
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('cta_text', 80)->nullable();
            $table->string('cta_url')->nullable();
            $table->string('bg_color', 24)->nullable();
            $table->string('text_color', 24)->nullable();
            $table->string('image_path')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('status', 20)->default('subscribed')->index(); // subscribed, unsubscribed
            $table->string('source', 40)->default('footer');
            $table->timestamp('subscribed_at')->useCurrent();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('countries')->nullable(); // ["IN"] or ["*"]
            $table->json('states')->nullable();
            $table->text('pin_codes')->nullable(); // comma/range e.g. 380001-380099, 400001
            $table->text('restricted_pin_codes')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_zone_id')->constrained('shipping_zones')->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 60);
            $table->string('calculation_type', 30)->default('flat_rate'); // flat_rate, free_shipping, order_value, weight_based, local_pickup
            $table->decimal('cost', 12, 2)->default(0);
            $table->decimal('min_order_amount', 12, 2)->nullable();
            $table->decimal('max_order_amount', 12, 2)->nullable();
            $table->decimal('free_above_amount', 12, 2)->nullable();
            $table->decimal('rate_per_kg', 12, 2)->nullable();
            $table->unsignedTinyInteger('estimated_days_min')->default(2);
            $table->unsignedTinyInteger('estimated_days_max')->default(5);
            $table->boolean('is_taxable')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique(); // cod, manual_bank, razorpay, stripe
            $table->string('name');
            $table->string('display_name');
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->string('driver', 30); // cod, manual, razorpay, stripe
            $table->boolean('is_enabled')->default(false)->index();
            $table->boolean('is_sandbox')->default(true);
            $table->decimal('min_order_amount', 12, 2)->nullable();
            $table->decimal('max_order_amount', 12, 2)->nullable();
            $table->decimal('extra_fee', 12, 2)->default(0);
            $table->longText('config')->nullable(); // encrypted JSON
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('shipping_methods');
        Schema::dropIfExists('shipping_zones');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('promotional_banners');
        Schema::dropIfExists('flash_sales');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
