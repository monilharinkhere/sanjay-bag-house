<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\SettingsService;
use App\Support\InstallerState;
use Database\Seeders\CoreSystemSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionAuditIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_bestsellers_collection_and_all_storefront_queries_have_zero_mysql_missing_or_ambiguous_columns(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Also create a manual collection with attached products to test `collection_product` join disambiguation
        $manualCollection = Collection::create([
            'name' => 'Boardroom Capsule',
            'slug' => 'boardroom-capsule',
            'type' => 'manual',
            'is_visible' => true,
            'sort_order' => 1,
        ]);
        $productIds = Product::take(3)->pluck('id')->all();
        $manualCollection->products()->sync([
            $productIds[0] => ['sort_order' => 2],
            $productIds[1] => ['sort_order' => 1],
        ]);

        // Build schema column map across all tables
        $tableCols = [];
        foreach (DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $t) {
            $cols = [];
            foreach (DB::select("PRAGMA table_info(\"{$t->name}\")") as $c) {
                $cols[$c->name] = true;
            }
            $tableCols[$t->name] = $cols;
        }

        $sqlViolations = [];
        DB::listen(function ($query) use ($tableCols, &$sqlViolations) {
            $sql = $query->sql;
            if (str_contains($sql, 'sqlite_master') || str_contains($sql, 'PRAGMA')) {
                return;
            }

            $referencedTables = [];
            if (preg_match_all('/(?:from|join|into|update)\s+["`]([a-zA-Z0-9_]+)["`]/i', $sql, $tm)) {
                foreach ($tm[1] as $tbl) {
                    if (isset($tableCols[$tbl])) {
                        $referencedTables[$tbl] = $tableCols[$tbl];
                    }
                }
            }
            if (empty($referencedTables)) {
                return;
            }

            if (preg_match_all('/["`]([a-zA-Z0-9_]+)["`]\.["`]([a-zA-Z0-9_]+)["`]/', $sql, $qm, PREG_SET_ORDER)) {
                foreach ($qm as $pair) {
                    if (isset($tableCols[$pair[1]]) && ! isset($tableCols[$pair[1]][$pair[2]])) {
                        $sqlViolations[] = "Missing column {$pair[1]}.{$pair[2]} in {$sql}";
                    }
                }
            }

            $stripped = preg_replace('/["`]([a-zA-Z0-9_]+)["`]\.["`]([a-zA-Z0-9_]+)["`]/', '', $sql);
            if (preg_match_all('/["`]([a-zA-Z0-9_]+)["`]/', $stripped, $um)) {
                foreach ($um[1] as $ident) {
                    if (isset($tableCols[$ident])) {
                        continue;
                    }
                    if (preg_match('/\bas\s+["`]'.preg_quote($ident, '/').'["`]/i', $sql)) {
                        continue;
                    }
                    $matches = [];
                    foreach ($referencedTables as $tbl => $cols) {
                        if (isset($cols[$ident])) {
                            $matches[] = $tbl;
                        }
                    }
                    if (count($matches) === 0) {
                        $sqlViolations[] = "Missing unqualified column {$ident} in {$sql}";
                    } elseif (count($matches) > 1) {
                        $sqlViolations[] = "Ambiguous column {$ident} across (".implode(',', $matches).") in {$sql}";
                    }
                }
            }
        });

        // Verify exact reported error URL + all sort modes + manual collection + filters
        $routes = [
            '/',
            '/collection/bestsellers',
            '/collection/bestsellers?sort=featured',
            '/collection/bestsellers?sort=price_asc',
            '/collection/bestsellers?sort=best_selling',
            '/collection/boardroom-capsule?sort=featured',
            '/collection/boardroom-capsule?sort=newest',
            '/shop?sort=featured',
            '/shop?sort=newest',
            '/shop?sort=price_asc',
            '/shop?sort=price_desc',
            '/shop?sort=best_selling',
            '/shop?sort=rating',
            '/shop?q=leather&in_stock=1&on_sale=1&min_price=500&max_price=90000',
            '/api/search-suggest?q=briefcase',
            '/sitemap.xml',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->assertSame([], $sqlViolations, "Detected MySQL schema/query violations:\n".implode("\n", $sqlViolations));
    }

    public function test_existing_database_upgrade_migration_is_idempotent_and_preserves_live_records(): void
    {
        $this->seed(CoreSystemSeeder::class);

        // Create pre-existing production records: custom store name, custom dev credit, inactive brand, product, customer, order
        app(SettingsService::class)->setMany([
            'store_name' => 'Sanjay Heritage Flagship',
            'developer_credit_name' => 'Custom Retained Agency',
        ]);

        $inactiveBrand = Brand::create([
            'name' => 'Archived Label',
            'slug' => 'archived-label',
            'is_active' => false,
            'is_visible' => false,
        ]);

        $liveProduct = Product::create([
            'name' => 'Heritage Attaché No. 1',
            'slug' => 'heritage-attache-no-1',
            'sku' => 'SBH-LIVE-001',
            'regular_price' => 18900,
            'stock_quantity' => 7,
            'status' => 'published',
            'visibility' => 'visible',
            'sort_order' => 3,
        ]);

        $liveOrder = Order::create([
            'order_number' => 'SBH-LIVE-9001',
            'customer_name' => 'Rohan Mehta',
            'customer_email' => 'rohan@example.com',
            'customer_phone' => '9825012345',
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method_code' => 'cod',
            'payment_method_title' => 'Cash on Delivery',
            'currency_code' => 'INR',
            'subtotal' => 18900,
            'grand_total' => 18900,
            'shipping_address' => ['line1' => 'CG Road', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380009'],
            'billing_address' => ['line1' => 'CG Road', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380009'],
            'placed_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_02_000060_production_schema_integrity_and_developer_credit.php');

        // Run upgrade migration multiple times to prove 100% idempotency
        $migration->up();
        $migration->up();

        $this->assertTrue(Schema::hasColumn('products', 'sort_order'));
        $this->assertTrue(Schema::hasColumn('products', 'material'));
        $this->assertTrue(Schema::hasColumn('products', 'dimensions'));
        $this->assertTrue(Schema::hasColumn('brands', 'is_visible'));

        // Verify zero data loss & zero overwriting of existing settings
        $this->assertTrue(Product::whereKey($liveProduct->id)->where('sort_order', 3)->exists());
        $this->assertTrue(Order::whereKey($liveOrder->id)->where('order_number', 'SBH-LIVE-9001')->exists());
        $this->assertFalse((bool) $inactiveBrand->fresh()->is_visible);

        app(SettingsService::class)->flush();
        $this->assertSame('Sanjay Heritage Flagship', app(SettingsService::class)->get('store_name'));
        $this->assertSame('Custom Retained Agency', app(SettingsService::class)->get('developer_credit_name'));
    }

    public function test_completely_empty_database_and_disabled_homepage_sections_render_without_errors(): void
    {
        // Zero products, zero categories, zero collections, zero brands, zero CMS pages, zero FAQs!
        $this->assertSame(0, Product::count());
        $this->assertSame(0, Category::count());
        $this->assertSame(0, Collection::count());

        foreach ([
            '/',
            '/shop',
            '/collections',
            '/blog',
            '/faq',
            '/contact',
            '/cart',
            '/wishlist',
            '/login',
            '/register',
            '/forgot-password',
            '/page/privacy-policy',
            '/page/terms-and-conditions',
            '/page/shipping-policy',
            '/page/return-and-refund-policy',
            '/sitemap.xml',
            '/robots.txt',
        ] as $emptyDbRoute) {
            $this->get($emptyDbRoute)->assertOk();
        }

        // Disable ALL homepage sections and confirm luxury fallback state renders cleanly with 200 OK
        PageSection::query()->update(['is_enabled' => false]);
        $homeWhenDisabled = $this->get('/');
        $homeWhenDisabled->assertOk();
        $homeWhenDisabled->assertSee('Explore Catalog');
    }

    public function test_dynamic_developer_credit_admin_settings_storefront_visibility_and_reset(): void
    {
        Storage::fake('public');
        $this->seed(CoreSystemSeeder::class);

        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        // Save custom developer credit with badge SVG, link, new tab, nofollow, heart, year, note, and homepage_only visibility
        $dirtySvg = UploadedFile::fake()->createWithContent(
            'studio-badge.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" onload="evil()"><script>alert(1)</script><circle cx="5" cy="5" r="4"/></svg>'
        );

        $this->post('/admin/settings', [
            '_active_tab' => 'footer_credit',
            '_present_booleans' => [
                'developer_credit_enabled',
                'developer_credit_open_new_tab',
                'developer_credit_rel_nofollow',
                'developer_credit_show_heart',
            ],
            'developer_credit_enabled' => '1',
            'developer_credit_prefix' => 'Architected by',
            'developer_credit_name' => 'Atelier Crafted Web',
            'developer_credit_url' => 'https://atelier.example.com',
            'developer_credit_open_new_tab' => '1',
            'developer_credit_rel_nofollow' => '1',
            'developer_credit_show_heart' => '1',
            'developer_credit_year' => '2026',
            'developer_credit_custom_note' => 'Ahmedabad Digital Craft',
            'developer_credit_alignment' => 'center',
            'developer_credit_visibility' => 'homepage_only',
            'developer_credit_text_color' => '#D8BE8B',
            'developer_credit_hover_color' => '#FFFFFF',
            'developer_credit_logo_file' => $dirtySvg,
        ])->assertRedirect(route('admin.settings.index', ['tab' => 'footer_credit']));

        // Visible on homepage with link, target="_blank", rel="noopener noreferrer nofollow"
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Architected by');
        $home->assertSee('Atelier Crafted Web');
        $home->assertSee('https://atelier.example.com');
        $home->assertSee('noopener noreferrer nofollow');
        $home->assertSee('Ahmedabad Digital Craft');

        // Hidden on /shop because visibility === homepage_only
        $shop = $this->get('/shop');
        $shop->assertOk();
        $shop->assertDontSee('Atelier Crafted Web');

        // Disable developer credit -> disappears on homepage too
        $this->post('/admin/settings', [
            '_active_tab' => 'footer_credit',
            '_present_booleans' => ['developer_credit_enabled'],
        ])->assertRedirect();

        $this->get('/')->assertDontSee('Atelier Crafted Web');

        // Reset to default -> restores default developer credit across all pages
        $this->post('/admin/settings/developer-credit/reset')
            ->assertRedirect(route('admin.settings.index', ['tab' => 'footer_credit']));

        $this->get('/shop')->assertSee('Sanjay Studio Digital');
    }

    public function test_guided_installer_completes_clean_zero_demo_setup_and_strictly_locks_reinstallation(): void
    {
        $lockPath = InstallerState::lockFilePath();
        @unlink($lockPath);

        try {
            $this->get('/install')->assertOk()->assertSee('Platform Readiness');

            $this->postJson('/install/test-db', [
                'db_connection' => 'sqlite',
            ])->assertOk()->assertJson(['ok' => true]);

            $response = $this->post('/install', [
                'store_name' => 'Sanjay Bespoke Trunk Co.',
                'store_email' => 'hello@sanjaybespoke.com',
                'app_url' => 'https://sanjaybespoke.com',
                'db_connection' => 'sqlite',
                'admin_name' => 'Monil Harinkhere',
                'admin_email' => 'founder@sanjaybespoke.com',
                'admin_password' => 'StrongPass#2026',
                'admin_password_confirmation' => 'StrongPass#2026',
                'install_demo_data' => '0',
            ]);

            $response->assertRedirect(route('admin.dashboard'));
            $this->assertFileExists($lockPath);

            // Clean zero-demo-data install: 0 demo products, custom Super Admin created!
            $this->assertSame(0, Product::count());
            $this->assertTrue(User::where('email', 'founder@sanjaybespoke.com')->where('is_admin', true)->exists());
            $this->assertSame('Sanjay Bespoke Trunk Co.', app(SettingsService::class)->get('store_name'));

            // Reinstallation attempts are strictly blocked with HTTP 403 Forbidden
            $this->get('/install')->assertForbidden();
            $this->post('/install', [])->assertForbidden();
        } finally {
            @unlink($lockPath);
        }
    }

    public function test_rbac_staff_login_and_carbon3_password_reset_token_expiration(): void
    {
        $this->seed(CoreSystemSeeder::class);

        // Create a non-super-admin Product Manager staff user (`is_admin = false`, assigned RBAC role)
        $catalogRole = Role::where('slug', 'product-manager')->firstOrFail();
        $staff = User::create([
            'name' => 'Catalog Specialist',
            'email' => 'catalog@sanjaybaghouse.com',
            'password' => 'StaffPass#2026',
            'is_admin' => false,
            'status' => 'active',
        ]);
        $staff->roles()->sync([$catalogRole->id]);

        // Staff user can sign in via /admin/login and access /admin/products, but gets 403 on /admin/roles
        $this->post('/admin/login', [
            'email' => 'catalog@sanjaybaghouse.com',
            'password' => 'StaffPass#2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/products')->assertOk();
        $this->get('/admin/roles')->assertForbidden();

        auth()->logout();

        // Customer password reset token older than 60 minutes MUST be rejected (Carbon 3 signed-diff regression test)
        $customer = User::create([
            'name' => 'Priya Shah',
            'email' => 'priya@example.com',
            'password' => 'OldPass#2026',
            'is_admin' => false,
            'status' => 'active',
        ]);

        $plainToken = 'expired-reset-token-1234567890';
        DB::table('password_reset_tokens')->insert([
            'email' => $customer->email,
            'token' => Hash::make($plainToken),
            'created_at' => now()->subMinutes(95),
        ]);

        $expiredAttempt = $this->post('/reset-password', [
            'token' => $plainToken,
            'email' => $customer->email,
            'password' => 'NewPass#2026',
            'password_confirmation' => 'NewPass#2026',
        ]);
        $expiredAttempt->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('NewPass#2026', $customer->fresh()->password));

        // Fresh token within 60 minutes succeeds
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $customer->email],
            ['token' => Hash::make($plainToken), 'created_at' => now()->subMinutes(10)]
        );

        $this->post('/reset-password', [
            'token' => $plainToken,
            'email' => $customer->email,
            'password' => 'NewPass#2026',
            'password_confirmation' => 'NewPass#2026',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('NewPass#2026', $customer->fresh()->password));
    }

    public function test_admin_crud_for_product_sort_order_brand_visibility_and_custom_error_views(): void
    {
        $this->seed(CoreSystemSeeder::class);
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        // Create brand -> both is_active and is_visible default to true; toggle via updateBrand
        $this->post('/admin/brands', [
            'name' => 'Sabarmati Leatherworks',
            'description' => 'Small-batch heritage hides',
            'sort_order' => 2,
        ])->assertRedirect();

        $brand = Brand::where('slug', 'sabarmati-leatherworks')->firstOrFail();
        $this->assertTrue((bool) $brand->is_active);
        $this->assertTrue((bool) $brand->is_visible);

        $this->put("/admin/brands/{$brand->id}", [
            'name' => 'Sabarmati Leatherworks Updated',
            'is_visible' => '0',
            'sort_order' => 5,
        ])->assertRedirect();

        $brand->refresh();
        $this->assertFalse((bool) $brand->is_visible);
        $this->assertFalse((bool) $brand->is_active);
        $this->assertSame(5, $brand->sort_order);

        // Create product with explicit sort_order, material, and dimensions
        $this->post('/admin/products', [
            'name' => 'Executive Valise 48H',
            'sku' => 'SBH-VAL-048',
            'product_type' => 'simple',
            'status' => 'published',
            'visibility' => 'visible',
            'regular_price' => 24500,
            'tax_class' => 'standard',
            'stock_quantity' => 9,
            'low_stock_threshold' => 2,
            'sort_order' => 12,
            'material' => 'Full-Grain Vegetable-Tanned Leather',
            'dimensions' => '52 × 36 × 22 cm',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'SBH-VAL-048')->firstOrFail();
        $this->assertSame(12, $product->sort_order);
        $this->assertSame('Full-Grain Vegetable-Tanned Leather', $product->material);
        $this->assertSame('52 × 36 × 22 cm', $product->dimensions);

        // Verify all 6 custom luxury error views render cleanly without throwing
        foreach (['403', '404', '419', '429', '500', '503'] as $errorCode) {
            $html = view("errors.{$errorCode}")->render();
            $this->assertStringContainsString($errorCode, $html);
            $this->assertStringNotContainsString('SQLSTATE', $html);
        }
    }

    public function test_uploaded_pdfs_and_images_load_reliably_even_without_storage_symlink(): void
    {
        (new CoreSystemSeeder)->run();
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        $pdfBytes = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
        $pdfUpload = \Illuminate\Http\UploadedFile::fake()->createWithContent('atelier-care-guide.pdf', $pdfBytes);
        $imgUpload = \Illuminate\Http\UploadedFile::fake()->image('bespoke-folio.jpg', 640, 480);

        // 1) Upload both PDF and image via Media Library
        $this->post('/admin/media', [
            'files' => [$pdfUpload, $imgUpload],
            'alt_text' => 'Atelier Care Guide & Folio',
        ])->assertRedirect();

        $pdfMedia = \App\Models\MediaFile::where('file_type', 'document')->latest('id')->firstOrFail();
        $imgMedia = \App\Models\MediaFile::where('file_type', 'image')->latest('id')->firstOrFail();

        $this->assertSame('application/pdf', $pdfMedia->mime_type);
        $this->assertStringStartsWith('/uploads/media/', $pdfMedia->url());
        $this->assertStringStartsWith('/uploads/media/', $imgMedia->url());

        // 2) Simulate shared hosting where public/storage symlink is disabled or missing
        $publicStorage = public_path('storage');
        if (is_link($publicStorage)) {
            @unlink($publicStorage);
        }

        try {
            // PDF serves inline with application/pdf on /uploads/* AND legacy /storage/*
            $pdfResp = $this->get($pdfMedia->url());
            $pdfResp->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('Content-Type'));
            $this->assertStringContainsString('inline', (string) $pdfResp->headers->get('Content-Disposition'));

            $legacyStorageUrl = '/storage/'.ltrim($pdfMedia->path, '/');
            $this->get($legacyStorageUrl)->assertOk();

            // ?download=1 forces attachment download
            $dlResp = $this->get($pdfMedia->url().'?download=1');
            $dlResp->assertOk();
            $this->assertStringContainsString('attachment', (string) $dlResp->headers->get('Content-Disposition'));

            // Uploaded image serves with image/jpeg
            $imgResp = $this->get($imgMedia->url());
            $imgResp->assertOk();
            $this->assertStringContainsString('image/jpeg', (string) $imgResp->headers->get('Content-Type'));

            // Path traversal is strictly rejected
            $this->get('/uploads/../../.env')->assertNotFound();
            $this->get('/storage/../../.env')->assertNotFound();

            // 3) Product brochure PDF + primary featured image upload works end-to-end
            $brochureUpload = \Illuminate\Http\UploadedFile::fake()->createWithContent('spec-sheet.pdf', $pdfBytes);
            $primaryImg = \Illuminate\Http\UploadedFile::fake()->image('trunk-hero.png', 500, 500);

            $this->post('/admin/products', [
                'name' => 'Grand Continental Trunk',
                'sku' => 'SBH-TRK-900',
                'product_type' => 'simple',
                'status' => 'published',
                'visibility' => 'visible',
                'regular_price' => 32900,
                'tax_class' => 'standard',
                'stock_quantity' => 5,
                'low_stock_threshold' => 1,
                'featured_image_file' => $primaryImg,
                'brochure_file' => $brochureUpload,
            ])->assertRedirect(route('admin.products.index'));

            $trunk = Product::where('sku', 'SBH-TRK-900')->firstOrFail();
            $this->assertStringStartsWith('/uploads/media/', (string) $trunk->featured_image);
            $this->assertArrayHasKey('Product Brochure PDF', $trunk->specifications ?? []);

            $pdpResp = $this->get(route('product.show', $trunk->slug));
            $pdpResp->assertOk();
            $pdpResp->assertSee('View / Download PDF');
        } finally {
            if (! file_exists($publicStorage) && ! is_link($publicStorage) && function_exists('symlink')) {
                @symlink('../storage/app/public', $publicStorage);
            }
        }
    }
}
