<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\CollectionService;
use App\Services\InventoryService;
use App\Services\MediaService;
use App\Services\RbacService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase3CatalogInventoryMediaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        app(RbacService::class)->syncPermissionsAndRoles();
        $this->admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $this->admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);
    }

    public function test_variable_product_creation_variants_and_duplication(): void
    {
        $cat = Category::create(['name' => 'Luggage', 'slug' => 'luggage', 'layout_style' => 'editorial']);

        $this->actingAs($this->admin)->post('/admin/products', [
            'name' => 'Heritage Cabin Trolley',
            'sku' => 'SBH-CABIN-01',
            'product_type' => 'variable',
            'status' => 'published',
            'visibility' => 'visible',
            'primary_category_id' => $cat->id,
            'regular_price' => 18999,
            'sale_price' => 15999,
            'tax_class' => 'standard',
            'stock_quantity' => 0,
            'low_stock_threshold' => 4,
            'manage_stock' => 1,
            'spec_keys' => ['Shell', 'Wheels'],
            'spec_values' => ['German Polycarbonate', '360 Silent Spinner'],
            'variants' => [
                ['name' => 'Obsidian Black / Cabin 55cm', 'sku' => 'SBH-CABIN-01-BLK', 'color' => 'Obsidian Black', 'size' => 'Cabin 55cm', 'regular_price' => 18999, 'stock_quantity' => 8],
                ['name' => 'Saddle Cognac / Cabin 55cm', 'sku' => 'SBH-CABIN-01-COG', 'color' => 'Saddle Cognac', 'size' => 'Cabin 55cm', 'regular_price' => 19499, 'stock_quantity' => 5],
            ],
        ])->assertRedirect('/admin/products');

        $product = Product::where('sku', 'SBH-CABIN-01')->firstOrFail();
        $this->assertSame(13, $product->stock_quantity);
        $this->assertSame(2, $product->variants()->count());
        $this->assertSame('German Polycarbonate', $product->specifications['Shell']);

        // Duplicate product
        $this->actingAs($this->admin)->post("/admin/products/{$product->id}/duplicate")
            ->assertRedirect();
        $this->assertSame(2, Product::count());
    }

    public function test_nested_categories_and_automatic_rule_collections(): void
    {
        $parent = Category::create(['name' => 'Bags', 'slug' => 'bags', 'layout_style' => 'editorial']);
        $child = Category::create(['name' => 'Executive Briefcases', 'slug' => 'briefcases', 'parent_id' => $parent->id, 'layout_style' => 'grid']);

        $this->assertCount(2, $child->breadcrumbs());

        Product::create([
            'name' => 'Diplomat Briefcase',
            'slug' => 'diplomat-briefcase',
            'sku' => 'SBH-BRF-01',
            'regular_price' => 12500,
            'sale_price' => 9999,
            'stock_quantity' => 10,
            'status' => 'published',
            'visibility' => 'visible',
        ]);

        $autoCol = Collection::create([
            'name' => 'Privilege Sale',
            'slug' => 'privilege-sale',
            'type' => 'automatic',
            'rules' => ['match' => 'all', 'conditions' => [['field' => 'on_sale', 'operator' => '=', 'value' => '1']]],
        ]);

        $matched = app(CollectionService::class)->queryForCollection($autoCol)->get();
        $this->assertCount(1, $matched);
        $this->assertSame('SBH-BRF-01', $matched->first()->sku);
    }

    public function test_inventory_adjustments_ledger_and_media_webp_safe_deletion(): void
    {
        Storage::fake('public');

        $product = Product::create([
            'name' => 'Artisan Weekender',
            'slug' => 'artisan-weekender',
            'sku' => 'SBH-WKD-01',
            'regular_price' => 14500,
            'stock_quantity' => 10,
            'low_stock_threshold' => 4,
            'manage_stock' => true,
            'status' => 'published',
            'visibility' => 'visible',
        ]);

        $inv = app(InventoryService::class);
        $mv = $inv->adjustStock($product, -7, 'delta', 'adjustment', null, 'Showroom allocation');
        $this->assertSame(3, $mv->quantity_after);
        $this->assertDatabaseHas('system_notifications', ['event_type' => 'low_stock']);

        // Media upload + WebP conversion + safe deletion check
        $fakeImg = UploadedFile::fake()->image('weekender.jpg', 900, 900);
        $mediaService = app(MediaService::class);
        $media = $mediaService->upload($fakeImg, null, 'Artisan Weekender Bag');

        $this->assertSame(900, $media->width);
        $this->assertNotNull($media->webp_path);

        // Attach to product -> non-forced delete must refuse
        $product->update(['featured_image' => $media->url()]);
        $this->assertFalse($mediaService->delete($media, false));
        $this->assertTrue($mediaService->delete($media, true));
    }
}
