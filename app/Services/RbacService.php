<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;

class RbacService
{
    public static function modules(): array
    {
        return [
            'dashboard' => ['label' => 'Business Dashboard', 'actions' => ['view', 'export']],
            'products' => ['label' => 'Products', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'publish', 'manage']],
            'categories' => ['label' => 'Categories & Collections', 'actions' => ['view', 'create', 'edit', 'delete', 'manage']],
            'inventory' => ['label' => 'Inventory Management', 'actions' => ['view', 'edit', 'export', 'manage']],
            'orders' => ['label' => 'Order Management', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'manage']],
            'customers' => ['label' => 'Customer Management', 'actions' => ['view', 'create', 'edit', 'delete', 'export', 'manage']],
            'marketing' => ['label' => 'Marketing & Promotions', 'actions' => ['view', 'create', 'edit', 'delete', 'publish', 'manage']],
            'cms' => ['label' => 'CMS Pages, Blog & FAQ', 'actions' => ['view', 'create', 'edit', 'delete', 'publish', 'manage']],
            'builder' => ['label' => 'Visual Website Builder', 'actions' => ['view', 'edit', 'publish', 'manage']],
            'themes' => ['label' => 'Theme Customization Studio', 'actions' => ['view', 'edit', 'publish', 'manage']],
            'media' => ['label' => 'Media Library', 'actions' => ['view', 'create', 'edit', 'delete', 'manage']],
            'navigation' => ['label' => 'Navigation & Menus', 'actions' => ['view', 'edit', 'manage']],
            'seo' => ['label' => 'SEO & Redirects', 'actions' => ['view', 'edit', 'manage']],
            'payments' => ['label' => 'Payment Gateways', 'actions' => ['view', 'edit', 'manage']],
            'shipping' => ['label' => 'Shipping & Delivery', 'actions' => ['view', 'create', 'edit', 'delete', 'manage']],
            'notifications' => ['label' => 'Notifications & Templates', 'actions' => ['view', 'edit', 'manage']],
            'settings' => ['label' => 'Business Settings', 'actions' => ['view', 'edit', 'manage']],
            'roles' => ['label' => 'Roles, Permissions & Audit Logs', 'actions' => ['view', 'create', 'edit', 'delete', 'manage']],
            'backups' => ['label' => 'Backups & System Maintenance', 'actions' => ['view', 'create', 'delete', 'manage']],
        ];
    }

    public static function defaultRoles(): array
    {
        return [
            [
                'name' => 'Super Administrator',
                'slug' => 'super-admin',
                'description' => 'Unrestricted control across every module, security configuration, role, and backup.',
                'is_system' => true,
                'permissions' => ['*'],
            ],
            [
                'name' => 'Store Manager',
                'slug' => 'store-manager',
                'description' => 'Full operational management of catalog, orders, customers, marketing, builder, shipping, and settings.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view', 'dashboard.export',
                    'products.manage', 'categories.manage', 'inventory.manage',
                    'orders.manage', 'customers.manage', 'marketing.manage',
                    'cms.manage', 'builder.manage', 'themes.manage', 'media.manage',
                    'navigation.manage', 'seo.manage', 'shipping.manage', 'notifications.manage', 'settings.view', 'settings.edit',
                ],
            ],
            [
                'name' => 'Product Manager',
                'slug' => 'product-manager',
                'description' => 'Manages products, variants, categories, collections, inventory, and media assets.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'products.manage', 'categories.manage', 'inventory.manage', 'media.manage', 'seo.view', 'seo.edit',
                ],
            ],
            [
                'name' => 'Order Manager',
                'slug' => 'order-manager',
                'description' => 'Processes customer orders, invoices, packing slips, shipments, returns, and refunds.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'orders.manage', 'inventory.view', 'inventory.edit', 'customers.view', 'shipping.view', 'shipping.edit',
                ],
            ],
            [
                'name' => 'Marketing Manager',
                'slug' => 'marketing-manager',
                'description' => 'Runs coupons, flash sales, promotional banners, SEO, newsletters, and campaigns.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view', 'dashboard.export',
                    'marketing.manage', 'seo.manage', 'cms.view', 'cms.edit', 'cms.publish',
                    'builder.view', 'builder.edit', 'media.view', 'media.create', 'products.view',
                ],
            ],
            [
                'name' => 'Content Manager',
                'slug' => 'content-manager',
                'description' => 'Creates and publishes CMS pages, blog posts, FAQs, navigation menus, builder sections, and media.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'cms.manage', 'builder.manage', 'themes.view', 'themes.edit',
                    'media.manage', 'navigation.manage', 'seo.view', 'seo.edit',
                ],
            ],
            [
                'name' => 'Customer Support',
                'slug' => 'customer-support',
                'description' => 'Assists customers with order inquiries, tracking, returns, contact messages, and account support.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'orders.view', 'orders.edit', 'customers.view', 'customers.edit',
                    'cms.view', 'products.view', 'inventory.view', 'notifications.view',
                ],
            ],
        ];
    }

    public function syncPermissionsAndRoles(): void
    {
        $allPermissions = [];

        foreach (self::modules() as $moduleKey => $meta) {
            foreach ($meta['actions'] as $action) {
                $slug = "{$moduleKey}.{$action}";
                $perm = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => ucfirst($action).' '.$meta['label'],
                        'module' => $moduleKey,
                        'action' => $action,
                    ]
                );
                $allPermissions[$slug] = $perm->id;
            }
        }

        foreach (self::defaultRoles() as $roleDef) {
            $role = Role::updateOrCreate(
                ['slug' => $roleDef['slug']],
                [
                    'name' => $roleDef['name'],
                    'description' => $roleDef['description'],
                    'is_system' => $roleDef['is_system'],
                ]
            );

            if ($roleDef['permissions'] === ['*']) {
                $role->permissions()->sync(array_values($allPermissions));
            } else {
                $ids = [];
                foreach ($roleDef['permissions'] as $permSlug) {
                    if (isset($allPermissions[$permSlug])) {
                        $ids[] = $allPermissions[$permSlug];
                    }
                    // Also attach granular actions if .manage is granted
                    if (str_ends_with($permSlug, '.manage')) {
                        $mod = substr($permSlug, 0, -7);
                        foreach ($allPermissions as $k => $id) {
                            if (str_starts_with($k, "{$mod}.")) {
                                $ids[] = $id;
                            }
                        }
                    }
                }
                $role->permissions()->sync(array_values(array_unique($ids)));
            }
        }
    }
}
