<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SystemBackup;
use App\Support\InstallerState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class Phase8InstallerBackupDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        config(['app.testing_force_uninstalled' => false]);
        if (File::exists(InstallerState::lockFilePath())) {
            File::delete(InstallerState::lockFilePath());
        }
        parent::tearDown();
    }

    public function test_installer_wizard_locks_after_completion_and_all_admin_and_storefront_modules_render(): void
    {
        config(['app.testing_force_uninstalled' => true]);

        // Uninstalled storefront redirects to /install
        $this->get('/')->assertRedirect('/install');
        $this->get('/install')->assertOk()->assertSee('Sanjay Bag House Commerce Suite');

        // Finalize installation with Demo Data enabled
        $this->post('/install/finalize', [
            'store_name' => 'Sanjay Bag House',
            'store_tagline' => 'Architectural Leather Goods & Fine Travel Carry',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'admin_name' => 'Sanjay Harinkhere',
            'admin_email' => 'owner@sanjaybaghouse.com',
            'admin_password' => 'RoyalLeather#2026',
            'admin_password_confirmation' => 'RoyalLeather#2026',
            'install_demo_data' => 1,
        ])->assertRedirect('/admin');

        // Installer is now locked (returns 404)
        $this->get('/install')->assertNotFound();

        // Demo catalog & demo orders exist
        $this->assertGreaterThanOrEqual(8, Product::where('is_demo', true)->count());
        $this->assertGreaterThanOrEqual(3, Order::where('is_demo', true)->count());

        // Every major Admin module renders 200 OK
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
