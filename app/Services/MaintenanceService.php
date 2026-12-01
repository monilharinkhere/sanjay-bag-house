<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Collection;
use App\Models\Coupon;
use App\Models\FlashSale;
use App\Models\MediaFile;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\PromotionalBanner;
use App\Models\SystemBackup;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class MaintenanceService
{
    public function healthReport(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_driver' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'storage_writable' => is_writable(storage_path()),
            'cache_writable' => is_writable(base_path('bootstrap/cache')),
            'public_storage_linked' => file_exists(public_path('storage')),
            'extensions' => [
                'pdo' => extension_loaded('pdo'),
                'mbstring' => extension_loaded('mbstring'),
                'openssl' => extension_loaded('openssl'),
                'gd' => extension_loaded('gd'),
                'fileinfo' => extension_loaded('fileinfo'),
                'curl' => extension_loaded('curl'),
            ],
            'demo_products_count' => Schema::hasTable('products') ? Product::where('is_demo', true)->count() : 0,
            'demo_orders_count' => Schema::hasTable('orders') ? Order::where('is_demo', true)->count() : 0,
        ];
    }

    /**
     * Creates a Hostinger-portable JSON database snapshot without requiring shell exec() or mysqldump.
     */
    public function createDatabaseBackup(?string $notes = null): SystemBackup
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $tables = Schema::getTableListing();
        $dump = [
            'meta' => [
                'generated_at' => now()->toIso8601String(),
                'app_name' => config('app.name'),
                'db_driver' => config('database.default'),
            ],
            'tables' => [],
        ];

        $totalRows = 0;
        foreach ($tables as $rawTable) {
            $table = str_contains($rawTable, '.') ? explode('.', $rawTable)[1] : $rawTable;
            if (in_array($table, ['sessions', 'cache', 'cache_locks', 'jobs', 'failed_jobs'], true)) {
                continue;
            }
            $rows = DB::table($table)->get()->map(fn ($r) => (array) $r)->all();
            $dump['tables'][$table] = $rows;
            $totalRows += count($rows);
        }

        $fileName = 'sbh-backup-'.now()->format('Ymd-His').'.json';
        $fullPath = $backupDir.'/'.$fileName;
        $json = json_encode($dump, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        File::put($fullPath, $json);

        return SystemBackup::create([
            'file_name' => $fileName,
            'storage_path' => 'backups/'.$fileName,
            'size_bytes' => strlen($json),
            'backup_type' => 'database',
            'tables_count' => count($dump['tables']),
            'rows_count' => $totalRows,
            'checksum_sha256' => hash('sha256', $json),
            'created_by' => Auth::id(),
            'notes' => $notes ?: 'Manual admin snapshot',
            'created_at' => now(),
        ]);
    }

    public function clearCaches(): void
    {
        Artisan::call('optimize:clear');
        app(SettingsService::class)->flush();
        app(ThemeService::class)->flush();
    }

    public function installDemoData(): void
    {
        app(DemoCatalogSeeder::class)->run();
    }

    /**
     * Safely removes ONLY records flagged is_demo = true, preserving real settings, themes, and real orders.
     */
    public function purgeDemoData(): array
    {
        return DB::transaction(function () {
            $counts = [
                'orders' => Order::where('is_demo', true)->delete(),
                'reviews' => ProductReview::where('is_demo', true)->delete(),
                'products' => Product::where('is_demo', true)->delete(),
                'collections' => Collection::where('is_demo', true)->delete(),
                'categories' => Category::where('is_demo', true)->delete(),
                'brands' => Brand::where('is_demo', true)->delete(),
                'coupons' => Coupon::where('is_demo', true)->delete(),
                'flash_sales' => FlashSale::where('is_demo', true)->delete(),
                'banners' => PromotionalBanner::where('is_demo', true)->delete(),
                'blog_posts' => BlogPost::where('is_demo', true)->delete(),
                'cms_pages' => CmsPage::where('is_demo', true)->where('is_system', false)->delete(),
                'media' => MediaFile::where('is_demo', true)->delete(),
            ];

            return $counts;
        });
    }
}
