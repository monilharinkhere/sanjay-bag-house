<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CustomerGroup;
use App\Models\EmailTemplate;
use App\Models\Faq;
use App\Models\MediaFolder;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\PaymentMethod;
use App\Models\ProductAttribute;
use App\Models\Role;
use App\Models\ShippingMethod;
use App\Models\ShippingZone;
use App\Models\User;
use App\Services\RbacService;
use App\Services\SettingsService;
use App\Services\ThemeService;
use Illuminate\Database\Seeder;

class CoreSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. RBAC Permissions & 7 Default System Roles
        app(RbacService::class)->syncPermissionsAndRoles();

        // 2. Default Customer Groups
        $groups = [
            ['name' => 'Standard Client', 'slug' => 'standard-client', 'discount_percentage' => 0, 'is_default' => true, 'description' => 'Default storefront client tier.'],
            ['name' => 'Private Salon VIP', 'slug' => 'private-salon-vip', 'discount_percentage' => 10, 'is_default' => false, 'description' => 'Repeat collectors enjoying 10% atelier privilege.'],
            ['name' => 'Corporate & Gifting', 'slug' => 'corporate-gifting', 'discount_percentage' => 15, 'is_default' => false, 'description' => 'Verified corporate and bespoke monogram accounts.'],
        ];
        foreach ($groups as $g) {
            CustomerGroup::updateOrCreate(['slug' => $g['slug']], $g);
        }

        // 3. Default Super Administrator (configurable via .env for manual Hostinger setup)
        if (! User::where('is_admin', true)->exists()) {
            $admin = User::create([
                'name' => env('ADMIN_NAME', 'Sanjay Harinkhere'),
                'email' => env('ADMIN_EMAIL', 'admin@sanjaybaghouse.com'),
                'phone' => env('ADMIN_PHONE', '+91 98250 09200'),
                'password' => env('ADMIN_PASSWORD', 'Admin@12345'),
                'is_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);
            $superRole = Role::where('slug', 'super-admin')->first();
            if ($superRole) {
                $admin->roles()->sync([$superRole->id]);
            }
        }

        // 4. Business Settings & 6 Theme Presets
        app(SettingsService::class)->seedDefaults();
        app(ThemeService::class)->seedPresets();

        // 5. Default Media Library Folders
        foreach (['Products', 'Categories', 'Editorial & Heroes', 'Brand Assets'] as $folderName) {
            MediaFolder::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($folderName)],
                ['name' => $folderName]
            );
        }

        // 6. Standard Product Attributes
        $attributes = [
            [
                'name' => 'Color',
                'slug' => 'color',
                'display_type' => 'swatch',
                'values' => [
                    ['label' => 'Obsidian Black', 'value' => 'Obsidian Black', 'color_hex' => '#141413'],
                    ['label' => 'Saddle Cognac', 'value' => 'Saddle Cognac', 'color_hex' => '#8B5A2B'],
                    ['label' => 'Espresso Brown', 'value' => 'Espresso Brown', 'color_hex' => '#3B2314'],
                    ['label' => 'Alabaster Sand', 'value' => 'Alabaster Sand', 'color_hex' => '#DDD3C2'],
                    ['label' => 'Deep Olive', 'value' => 'Deep Olive', 'color_hex' => '#3A4436'],
                ],
            ],
            [
                'name' => 'Size',
                'slug' => 'size',
                'display_type' => 'button',
                'values' => [
                    ['label' => 'Compact', 'value' => 'Compact'],
                    ['label' => 'Standard', 'value' => 'Standard'],
                    ['label' => 'Cabin 55cm', 'value' => 'Cabin 55cm'],
                    ['label' => 'Check-In 72cm', 'value' => 'Check-In 72cm'],
                ],
            ],
            [
                'name' => 'Hardware',
                'slug' => 'hardware',
                'display_type' => 'button',
                'values' => [
                    ['label' => 'Brushed Brass', 'value' => 'Brushed Brass'],
                    ['label' => 'Palladium Silver', 'value' => 'Palladium Silver'],
                    ['label' => 'Matte Gunmetal', 'value' => 'Matte Gunmetal'],
                ],
            ],
        ];
        foreach ($attributes as $attr) {
            ProductAttribute::updateOrCreate(['slug' => $attr['slug']], $attr);
        }

        // 7. Shipping Zones & Methods
        if (! ShippingZone::exists()) {
            $gujaratMetro = ShippingZone::create([
                'name' => 'Gujarat & Metro Express Zone',
                'countries' => ['IN'],
                'states' => ['Gujarat', 'Maharashtra', 'Delhi', 'Karnataka'],
                'pin_codes' => '380001-396999, 400001-400104, 110001-110097, 560001-560103',
                'restricted_pin_codes' => '999999',
                'is_active' => true,
                'sort_order' => 1,
            ]);
            ShippingMethod::create([
                'shipping_zone_id' => $gujaratMetro->id,
                'name' => 'Complimentary Insured Express',
                'code' => 'metro_free_above',
                'calculation_type' => 'order_value',
                'cost' => 199,
                'free_above_amount' => 4999,
                'estimated_days_min' => 1,
                'estimated_days_max' => 3,
                'is_active' => true,
                'sort_order' => 1,
            ]);
            ShippingMethod::create([
                'shipping_zone_id' => $gujaratMetro->id,
                'name' => 'Boutique Pickup — CG Road, Ahmedabad',
                'code' => 'boutique_pickup',
                'calculation_type' => 'local_pickup',
                'cost' => 0,
                'estimated_days_min' => 1,
                'estimated_days_max' => 1,
                'is_active' => true,
                'sort_order' => 2,
            ]);

            $restOfIndia = ShippingZone::create([
                'name' => 'All-India Insured Delivery',
                'countries' => ['*'],
                'states' => [],
                'pin_codes' => '*',
                'restricted_pin_codes' => '999999',
                'is_active' => true,
                'sort_order' => 2,
            ]);
            ShippingMethod::create([
                'shipping_zone_id' => $restOfIndia->id,
                'name' => 'Standard Insured Courier',
                'code' => 'india_standard',
                'calculation_type' => 'order_value',
                'cost' => 249,
                'free_above_amount' => 4999,
                'estimated_days_min' => 3,
                'estimated_days_max' => 6,
                'is_active' => true,
                'sort_order' => 1,
            ]);
            ShippingMethod::create([
                'shipping_zone_id' => $restOfIndia->id,
                'name' => 'Priority Air Cargo (Weight Based)',
                'code' => 'priority_air_weight',
                'calculation_type' => 'weight_based',
                'cost' => 150,
                'rate_per_kg' => 180,
                'estimated_days_min' => 1,
                'estimated_days_max' => 2,
                'is_active' => true,
                'sort_order' => 2,
            ]);
        }

        // 8. Modular Payment Methods
        $gateways = [
            [
                'code' => 'cod',
                'name' => 'Cash on Delivery',
                'display_name' => 'Cash on Delivery (Pay upon courier arrival)',
                'description' => 'Settle your order in cash or UPI upon insured doorstep delivery.',
                'instructions' => 'Please keep exact amount or UPI ready at the time of courier delivery.',
                'driver' => 'cod',
                'is_enabled' => true,
                'is_sandbox' => false,
                'max_order_amount' => 75000,
                'extra_fee' => 0,
                'config' => [],
                'sort_order' => 1,
            ],
            [
                'code' => 'manual_bank',
                'name' => 'Direct Bank / NEFT / RTGS / UPI Transfer',
                'display_name' => 'Direct Bank / Corporate UPI Transfer',
                'description' => 'Transfer directly to our corporate bank account and share reference ID for priority verification.',
                'instructions' => 'Beneficiary: Sanjay Bag House Pvt Ltd | HDFC Bank Navrangpura | A/C: 50200084912010 | IFSC: HDFC0000006 | UPI: atelier@hdfcbank',
                'driver' => 'manual',
                'is_enabled' => true,
                'is_sandbox' => false,
                'extra_fee' => 0,
                'config' => [],
                'sort_order' => 2,
            ],
            [
                'code' => 'razorpay',
                'name' => 'Razorpay Online Gateway',
                'display_name' => 'Cards, UPI, NetBanking & EMI (Razorpay)',
                'description' => 'Instant encrypted checkout via UPI, Visa, Mastercard, RuPay, and NetBanking.',
                'instructions' => 'Verified via server-side Razorpay HMAC-SHA256 signature validation.',
                'driver' => 'razorpay',
                'is_enabled' => false,
                'is_sandbox' => true,
                'extra_fee' => 0,
                'config' => ['key_id' => '', 'key_secret' => '', 'webhook_secret' => ''],
                'sort_order' => 3,
            ],
            [
                'code' => 'stripe',
                'name' => 'Stripe Global Cards',
                'display_name' => 'International Credit & Debit Cards (Stripe)',
                'description' => 'Global card checkout with 3D Secure and server-side Stripe webhook verification.',
                'instructions' => 'Verified via Stripe Checkout Session & signed webhook validation.',
                'driver' => 'stripe',
                'is_enabled' => false,
                'is_sandbox' => true,
                'extra_fee' => 0,
                'config' => ['publishable_key' => '', 'secret_key' => '', 'webhook_secret' => ''],
                'sort_order' => 4,
            ],
        ];
        foreach ($gateways as $gw) {
            PaymentMethod::updateOrCreate(['code' => $gw['code']], $gw);
        }

        // 9. System Legal & Corporate CMS Pages
        $pages = [
            [
                'title' => 'Our Maison & Craftsmanship',
                'slug' => 'about-us',
                'page_type' => 'standard',
                'template' => 'editorial',
                'excerpt' => 'Three decades of architectural leathercraft, precision saddle stitching, and enduring travel design from Ahmedabad to the world.',
                'content' => '<h2>Born of Material Honesty</h2><p>Founded with an uncompromising devotion to full-grain hides, solid cast brass hardware, and architectural silhouette, our maison builds bags and travel companions engineered to age with dignity across decades of journeys.</p><h3>Small-Batch Atelier Standards</h3><ul><li>100% Drum-dyed full-grain vegetable and chrome-free tanned leathers.</li><li>Reinforced stress points with waxed linen thread and hand-burnished edges.</li><li>Aerospace-grade German polycarbonate shells paired with whisper-quiet 360° Japanese spinner wheels.</li><li>5-Year Comprehensive Craftsmanship Warranty across every piece.</li></ul>',
                'is_system' => true,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'page_type' => 'legal',
                'template' => 'default',
                'excerpt' => 'How we safeguard your personal data, order records, and payment privacy.',
                'content' => '<h2>1. Information We Collect</h2><p>We collect only the contact, shipping, billing, and transaction metadata necessary to fulfill your orders, issue GST-compliant invoices, and honor craftsmanship warranties.</p><h2>2. Payment Security</h2><p>We never store raw card numbers or CVV credentials on our servers. All online transactions are processed over TLS encryption and verified server-side.</p><h2>3. Your Data Rights</h2><p>You may inspect, export, or request erasure of your personal account records at any time by contacting our client concierge.</p>',
                'is_system' => true,
            ],
            [
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
                'page_type' => 'legal',
                'template' => 'default',
                'excerpt' => 'Terms governing online purchases, intellectual property, pricing, and warranty coverage.',
                'content' => '<h2>1. General Terms</h2><p>By placing an order through our digital storefront, you agree to accurate billing disclosures and compliance with applicable commercial laws.</p><h2>2. Pricing & Availability</h2><p>All prices are displayed in the configured store currency and validated server-side prior to order confirmation. Stock is reserved atomically at checkout.</p>',
                'is_system' => true,
            ],
            [
                'title' => 'Shipping & Delivery Policy',
                'slug' => 'shipping-policy',
                'page_type' => 'legal',
                'template' => 'default',
                'excerpt' => 'Insured express dispatch timelines, packaging standards, and PIN-code coverage.',
                'content' => '<h2>Insured Atelier Dispatch</h2><p>Every piece is inspected, wrapped in breathable cotton dust bags, and dispatched in crush-tested archival boxes within 24–48 business hours.</p><p>Orders above our complimentary shipping threshold enjoy free insured courier delivery across serviceable PIN codes.</p>',
                'is_system' => true,
            ],
            [
                'title' => 'Return, Exchange & Warranty Policy',
                'slug' => 'return-and-refund-policy',
                'page_type' => 'legal',
                'template' => 'default',
                'excerpt' => '14-day unused return window and 5-year structural craftsmanship warranty.',
                'content' => '<h2>14-Day Effortless Returns</h2><p>Unused pieces in original dust-bag packaging with intact tags may be requested for return or exchange within 14 days of delivery directly from your Customer Account Dashboard.</p><h2>5-Year Craftsmanship Warranty</h2><p>All stitching, zippers, telescopic handles, and solid brass hardware are covered against manufacturing defects for 5 years.</p>',
                'is_system' => true,
            ],
        ];
        foreach ($pages as $pg) {
            CmsPage::updateOrCreate(
                ['slug' => $pg['slug']],
                array_merge($pg, ['status' => 'published', 'published_at' => now()])
            );
        }

        // 10. Default FAQs
        if (! Faq::exists()) {
            $faqs = [
                ['category' => 'Orders & Shipping', 'question' => 'How quickly are orders dispatched?', 'answer' => 'In-stock pieces are quality-inspected and handed over to our insured courier partners within 24 hours on business days. Metro deliveries arrive in 1–3 days.', 'sort_order' => 1, 'is_featured' => true],
                ['category' => 'Craftsmanship & Care', 'question' => 'What grade of leather is used in your bags?', 'answer' => 'We exclusively use top-selection full-grain hides that retain natural grain character and develop a rich patina over years of travel.', 'sort_order' => 2, 'is_featured' => true],
                ['category' => 'Returns & Warranty', 'question' => 'How do I initiate a return or warranty service?', 'answer' => 'Sign into your Client Account, open the delivered order, and submit a Return Request. Once inspected at our atelier, refunds or replacements are processed promptly.', 'sort_order' => 3, 'is_featured' => true],
                ['category' => 'Payments & GST', 'question' => 'Can I claim B2B GST input credit on corporate orders?', 'answer' => 'Yes. Enter your company GSTIN at checkout to receive a compliant Tax Invoice detailing HSN codes and CGST/SGST or IGST breakup.', 'sort_order' => 4, 'is_featured' => true],
            ];
            foreach ($faqs as $f) {
                Faq::create($f);
            }
        }

        // 11. Default Navigation Menus
        if (! NavigationMenu::exists()) {
            $header = NavigationMenu::create(['name' => 'Main Storefront Navigation', 'location' => 'header_primary', 'is_active' => true]);
            NavigationItem::create(['navigation_menu_id' => $header->id, 'label' => 'Shop All', 'item_type' => 'route', 'url' => '/shop', 'sort_order' => 1]);
            NavigationItem::create(['navigation_menu_id' => $header->id, 'label' => 'Categories', 'item_type' => 'custom', 'url' => '/shop', 'is_mega_menu' => true, 'sort_order' => 2]);
            NavigationItem::create(['navigation_menu_id' => $header->id, 'label' => 'Collections', 'item_type' => 'custom', 'url' => '/collections', 'badge_text' => 'Curated', 'sort_order' => 3]);
            NavigationItem::create(['navigation_menu_id' => $header->id, 'label' => 'Maison', 'item_type' => 'page', 'url' => '/page/about-us', 'sort_order' => 4]);
            NavigationItem::create(['navigation_menu_id' => $header->id, 'label' => 'Journal', 'item_type' => 'route', 'url' => '/blog', 'sort_order' => 5]);

            $f1 = NavigationMenu::create(['name' => 'Shop & Curations', 'location' => 'footer_col_1', 'is_active' => true]);
            NavigationItem::create(['navigation_menu_id' => $f1->id, 'label' => 'All Pieces', 'url' => '/shop', 'sort_order' => 1]);
            NavigationItem::create(['navigation_menu_id' => $f1->id, 'label' => 'Curated Collections', 'url' => '/collections', 'sort_order' => 2]);
            NavigationItem::create(['navigation_menu_id' => $f1->id, 'label' => 'Editorial Journal', 'url' => '/blog', 'sort_order' => 3]);

            $f2 = NavigationMenu::create(['name' => 'Client Concierge', 'location' => 'footer_col_2', 'is_active' => true]);
            NavigationItem::create(['navigation_menu_id' => $f2->id, 'label' => 'Track Your Order', 'url' => '/track-order', 'sort_order' => 1]);
            NavigationItem::create(['navigation_menu_id' => $f2->id, 'label' => 'Frequently Asked Questions', 'url' => '/faq', 'sort_order' => 2]);
            NavigationItem::create(['navigation_menu_id' => $f2->id, 'label' => 'Contact Our Boutique', 'url' => '/contact', 'sort_order' => 3]);
        }

        // 12. Configurable Email & Notification Templates
        $templates = [
            ['event_key' => 'order_placed', 'name' => 'Order Confirmation', 'subject' => 'Order Confirmed — {{order_number}} | {{store_name}}', 'heading' => 'Thank you for your order, {{customer_name}}', 'body_html' => '<p>We have received your order <strong>{{order_number}}</strong> totaling <strong>{{order_total}}</strong>. Our artisans are preparing your piece for insured dispatch.</p>'],
            ['event_key' => 'order_status_changed', 'name' => 'Order Status Update', 'subject' => 'Update on Order {{order_number}} — {{order_status}}', 'heading' => 'Your order status is now {{order_status}}', 'body_html' => '<p>Hello {{customer_name}}, your order <strong>{{order_number}}</strong> has progressed to <strong>{{order_status}}</strong>.</p>'],
            ['event_key' => 'order_cancelled', 'name' => 'Order Cancellation Notice', 'subject' => 'Order {{order_number}} Cancelled', 'heading' => 'Order Cancellation Confirmation', 'body_html' => '<p>Your order <strong>{{order_number}}</strong> has been cancelled as requested.</p>'],
            ['event_key' => 'low_stock_alert', 'name' => 'Low Inventory Alert', 'subject' => 'Low Stock Alert — {{product_name}}', 'heading' => 'Replenishment Recommended', 'body_html' => '<p>Product <strong>{{product_name}}</strong> ({{sku}}) has {{stock_quantity}} unit(s) remaining.</p>'],
            ['event_key' => 'return_update', 'name' => 'Return Request Update', 'subject' => 'Return {{return_number}} Update', 'heading' => 'Update on Return {{return_number}}', 'body_html' => '<p>Your return request <strong>{{return_number}}</strong> status is now <strong>{{return_status}}</strong>.</p>'],
        ];
        foreach ($templates as $tpl) {
            EmailTemplate::updateOrCreate(['event_key' => $tpl['event_key']], $tpl);
        }

        // 13. Default Editable Home Page Visual Builder Sections
        app(\App\Services\BuilderService::class)->seedDefaultHomeLayout();
    }
}
