<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SystemBackup;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase8BackupDemoDeploymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_seed_has_no_web_installer_and_all_admin_storefront_backup_and_demo_modules_work(): void
    {
        // Web installer routes do not exist
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('install.index'));
        $this->get('/install')->assertNotFound();

        // Manual database seed (simulating `php artisan migrate --seed --force` on Hostinger)
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        // Demo catalog & demo orders exist
        $this->assertGreaterThanOrEqual(8, Product::where('is_demo', true)->count());
        $this->assertGreaterThanOrEqual(3, Order::where('is_demo', true)->count());

        // Storefront & every major Admin module renders 200 OK
        $this->get('/')->assertOk();
        $this->get('/shop')->assertOk();

        foreach ([
            '/admin',
            '/admin/products',
            '/admin/categories',
            '/admin/inventory',
            '/admin/orders',
            '/admin/customers',
            '/admin/marketing',
            '/admin/cms',
            '/admin/navigation',
            '/admin/seo',
            '/admin/payments',
            '/admin/shipping',
            '/admin/notifications',
            '/admin/themes',
            '/admin/builder',
            '/admin/media',
            '/admin/settings',
            '/admin/roles',
            '/admin/maintenance',
        ] as $adminPath) {
            $this->get($adminPath)->assertOk();
        }

        // Portable JSON backup creation & download
        $this->post('/admin/maintenance/backups', ['notes' => 'Launch Snapshot'])->assertRedirect();
        $backup = SystemBackup::firstOrFail();
        $this->assertNotEmpty($backup->checksum_sha256);
        $this->get("/admin/maintenance/backups/{$backup->id}/download")->assertOk();

        // Add a real (non-demo) product, then purge demo data -> real product survives!
        $realProduct = Product::create([
            'name' => 'Bespoke Croc-Embossed Trunk',
            'slug' => 'bespoke-croc-embossed-trunk',
            'sku' => 'SBH-REAL-001',
            'regular_price' => 45000,
            'stock_quantity' => 3,
            'status' => 'published',
            'visibility' => 'visible',
            'is_demo' => false,
        ]);

        $this->post('/admin/maintenance/demo/purge')->assertRedirect();

        $this->assertSame(0, Product::where('is_demo', true)->count());
        $this->assertSame(0, Order::where('is_demo', true)->count());
        $this->assertTrue(Product::where('id', $realProduct->id)->exists());
    }
}
