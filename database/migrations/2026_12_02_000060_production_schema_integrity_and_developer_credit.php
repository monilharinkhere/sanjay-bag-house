<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Production-safe, additive, idempotent migration for Hostinger MySQL & SQLite.
     *
     * - Permanently fixes SQLSTATE[42S22]: Unknown column 'sort_order' in 'ORDER BY' on `products`
     * - Adds missing `products.material`, `products.dimensions`, and `brands.is_visible` (backfilled from `is_active`)
     * - Adds composite performance indexes safely without failing if an index already exists
     * - Seeds missing `developer_credit_*` settings non-destructively (preserving any existing admin edits)
     */
    public function up(): void
    {
        if (Schema::hasTable('brands') && ! Schema::hasColumn('brands', 'is_visible')) {
            Schema::table('brands', function (Blueprint $table) {
                $table->boolean('is_visible')->default(true)->index();
            });

            if (Schema::hasColumn('brands', 'is_active')) {
                DB::table('brands')->update([
                    'is_visible' => DB::raw('is_active'),
                ]);
            }
        }

        if (Schema::hasTable('products')) {
            $needsSortOrder = ! Schema::hasColumn('products', 'sort_order');
            $needsMaterial = ! Schema::hasColumn('products', 'material');
            $needsDimensions = ! Schema::hasColumn('products', 'dimensions');

            if ($needsSortOrder || $needsMaterial || $needsDimensions) {
                Schema::table('products', function (Blueprint $table) use ($needsSortOrder, $needsMaterial, $needsDimensions) {
                    if ($needsMaterial) {
                        $table->string('material', 180)->nullable();
                    }
                    if ($needsDimensions) {
                        $table->string('dimensions', 180)->nullable();
                    }
                    if ($needsSortOrder) {
                        $table->integer('sort_order')->default(0)->index();
                    }
                });
            }

            $this->ensureCompositeIndex(
                'products',
                'products_storefront_sort_idx',
                ['status', 'visibility', 'is_featured', 'sort_order']
            );
            $this->ensureCompositeIndex(
                'products',
                'products_storefront_category_idx',
                ['status', 'visibility', 'primary_category_id']
            );
        }

        if (Schema::hasTable('categories')) {
            $this->ensureCompositeIndex(
                'categories',
                'categories_nav_tree_idx',
                ['is_visible', 'parent_id', 'sort_order']
            );
        }

        if (Schema::hasTable('orders')) {
            $this->ensureCompositeIndex(
                'orders',
                'orders_payment_created_idx',
                ['payment_status', 'created_at']
            );
        }

        if (Schema::hasTable('settings')) {
            $now = now();
            $developerCreditDefaults = [
                'developer_credit_enabled' => ['group' => 'footer', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
                'developer_credit_prefix' => ['group' => 'footer', 'value' => 'Designed & Developed by', 'type' => 'string', 'is_public' => true],
                'developer_credit_name' => ['group' => 'footer', 'value' => 'Sanjay Studio Digital', 'type' => 'string', 'is_public' => true],
                'developer_credit_url' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_open_new_tab' => ['group' => 'footer', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
                'developer_credit_rel_nofollow' => ['group' => 'footer', 'value' => '0', 'type' => 'boolean', 'is_public' => true],
                'developer_credit_show_heart' => ['group' => 'footer', 'value' => '0', 'type' => 'boolean', 'is_public' => true],
                'developer_credit_custom_note' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_year' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_alignment' => ['group' => 'footer', 'value' => 'split', 'type' => 'string', 'is_public' => true],
                'developer_credit_text_color' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_hover_color' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_logo_path' => ['group' => 'footer', 'value' => '', 'type' => 'string', 'is_public' => true],
                'developer_credit_visibility' => ['group' => 'footer', 'value' => 'all_pages', 'type' => 'string', 'is_public' => true],
            ];

            foreach ($developerCreditDefaults as $key => $meta) {
                $exists = DB::table('settings')->where('key', $key)->exists();
                if (! $exists) {
                    DB::table('settings')->insert([
                        'key' => $key,
                        'group' => $meta['group'],
                        'value' => $meta['value'],
                        'type' => $meta['type'],
                        'is_public' => $meta['is_public'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive on production data: only drop composite helper indexes if rolled back.
        foreach ([
            'products' => ['products_storefront_sort_idx', 'products_storefront_category_idx'],
            'categories' => ['categories_nav_tree_idx'],
            'orders' => ['orders_payment_created_idx'],
        ] as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $existing = collect(Schema::getIndexes($table))->pluck('name')->all();
            foreach ($indexes as $indexName) {
                if (in_array($indexName, $existing, true)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($indexName));
                }
            }
        }
    }

    private function ensureCompositeIndex(string $table, string $indexName, array $columns): void
    {
        foreach ($columns as $col) {
            if (! Schema::hasColumn($table, $col)) {
                return;
            }
        }

        $existing = collect(Schema::getIndexes($table))->pluck('name')->all();
        if (! in_array($indexName, $existing, true)) {
            Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                $t->index($columns, $indexName);
            });
        }
    }
};
