<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\RbacService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5StorefrontAndCustomersTest extends TestCase
{
    use RefreshDatabase;

    public function test_predictive_search_quick_view_wishlist_and_customer_crm(): void
    {
        app(RbacService::class)->syncPermissionsAndRoles();
        $admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);

        $product = Product::create([
            'name' => 'Sovereign Leather Briefcase',
            'slug' => 'sovereign-leather-briefcase',
            'sku' => 'SBH-SOV-01',
            'short_description' => 'Hand-burnished full-grain briefcase.',
            'regular_price' => 16500,
            'sale_price' => 14900,
            'stock_quantity' => 12,
            'status' => 'published',
            'visibility' => 'visible',
        ]);

        // Instant Predictive Search JSON
        $this->getJson('/api/search-suggest?q=Sovereign')
            ->assertOk()
            ->assertJsonFragment(['sku' => 'SBH-SOV-01']);

        // Quick View JSON
        $this->getJson('/api/quick-view/sovereign-leather-briefcase')
            ->assertOk()
            ->assertJsonPath('name', 'Sovereign Leather Briefcase');

        // Wishlist toggle (authenticated customer)
        $customer = User::factory()->create(['is_admin' => false, 'status' => 'active']);
        $this->actingAs($customer)->postJson('/wishlist/toggle', ['product_id' => $product->id])
            ->assertOk()
            ->assertJsonPath('in_wishlist', true)
            ->assertJsonPath('count', 1);

        // Customer Saved Address
        $this->actingAs($customer)->post('/account/addresses', [
            'label' => 'Residence',
            'recipient_name' => 'Aarav Patel',
            'phone' => '+91 9876543210',
            'line1' => '14 Heritage Row, Navrangpura',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'postal_code' => '380009',
            'is_default_shipping' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('customer_addresses', ['user_id' => $customer->id, 'postal_code' => '380009']);

        // Admin CRM Update
        $this->actingAs($admin)->put("/admin/customers/{$customer->id}", [
            'name' => $customer->name,
            'phone' => '+91 9876543210',
            'status' => 'active',
            'tags_csv' => 'VIP, Private Client',
            'admin_notes' => 'Prefers saddle cognac leather.',
        ])->assertRedirect();

        $customer->refresh();
        $this->assertContains('VIP', $customer->tags);
    }
}
