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

    public function test_installer_locks_automatically_once_seeded_and_all_admin_storefront_backup_and_demo_modules_work(): void
    {
        $lockPath = \App\Support\InstallerState::lockFilePath();
        @unlink($lockPath);

        // Before seeding, fresh un-installed database allows Guided Setup Wizard
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('install.index'));
        $this->get('/install')->assertOk();

        // Manual database seed (simulating `php artisan migrate --force` + initial setup on Hostinger)
        $this->seed(DatabaseSeeder::class);

        // Once an admin account exists, /install is strictly locked with 403 Forbidden
        $this->get('/install')->assertForbidden();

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

    public function test_zero_config_bootstrap_provisions_env_key_storage_and_sqlite_automatically(): void
    {
        $sandboxDir = sys_get_temp_dir().'/sbh_zeroconfig_'.uniqid();
        mkdir($sandboxDir.'/database', 0775, true);
        file_put_contents($sandboxDir.'/database/starter.sqlite', 'SQLite format 3 starter payload');

        $prevEnv = getenv('APP_ENV');
        putenv('APP_ENV=production');
        $_ENV['APP_ENV'] = 'production';
        $_SERVER['APP_ENV'] = 'production';

        try {
            \App\Support\ZeroConfigBootstrap::prepare($sandboxDir);

            $this->assertFileExists($sandboxDir.'/.env');
            $envContent = (string) file_get_contents($sandboxDir.'/.env');
            $this->assertMatchesRegularExpression('/^APP_KEY=base64:\S+/m', $envContent);
            $this->assertStringContainsString('DB_CONNECTION=sqlite', $envContent);
            $this->assertFileExists($sandboxDir.'/database/database.sqlite');
            $this->assertSame('SQLite format 3 starter payload', file_get_contents($sandboxDir.'/database/database.sqlite'));
            $this->assertDirectoryExists($sandboxDir.'/storage/framework/sessions');
            $this->assertDirectoryExists($sandboxDir.'/storage/framework/views');
        } finally {
            putenv('APP_ENV='.($prevEnv !== false ? $prevEnv : 'testing'));
            $_ENV['APP_ENV'] = 'testing';
            $_SERVER['APP_ENV'] = 'testing';
            \Illuminate\Support\Facades\File::deleteDirectory($sandboxDir);
        }
    }
}
