<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Coupon;
use App\Models\FlashSale;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTimeline;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductRelation;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\PromotionalBanner;
use App\Models\User;
use App\Services\BuilderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->generateLuxuryDemoArtwork();

        // 0. Flagship Brand
        $brand = Brand::updateOrCreate(
            ['slug' => 'sanjay-bag-house'],
            [
                'name' => 'Sanjay Bag House Atelier',
                'description' => 'Handcrafted full-grain leather goods & engineered cabin travel carry from Ahmedabad.',
                'is_featured' => true,
                'is_active' => true,
                'is_demo' => true,
            ]
        );

        // 1. Categories
        $categoriesData = [
            ['name' => 'Executive Briefcases', 'slug' => 'executive-briefcases', 'description' => 'Full-grain vegetable-tanned portfolios and structured boardroom briefcases.', 'image_path' => '/demo-assets/briefcase-cognac.svg', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Cabin & Check-In Luggage', 'slug' => 'cabin-luggage', 'description' => 'Aerospace polycarbonate and leather-trimmed silent spinner rollers.', 'image_path' => '/demo-assets/cabin-roller-obsidian.svg', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Weekender Duffels', 'slug' => 'weekender-duffels', 'description' => 'Cabin-compliant 48-hour holdalls with dedicated shoe compartments.', 'image_path' => '/demo-assets/duffel-espresso.svg', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Architectural Totes', 'slug' => 'architectural-totes', 'description' => 'Sculpted everyday carry totes fitting 16-inch laptops effortlessly.', 'image_path' => '/demo-assets/tote-sand.svg', 'is_featured' => true, 'sort_order' => 4],
            ['name' => 'Urban Backpacks', 'slug' => 'urban-backpacks', 'description' => 'Ergonomic full-grain leather and weatherproof commuter rucksacks.', 'image_path' => '/demo-assets/backpack-olive.svg', 'is_featured' => true, 'sort_order' => 5],
            ['name' => 'Crossbody & Slings', 'slug' => 'crossbody-slings', 'description' => 'Compact hands-free city messengers and transit slings.', 'image_path' => '/demo-assets/sling-obsidian.svg', 'is_featured' => false, 'sort_order' => 6],
            ['name' => 'Small Leather Goods', 'slug' => 'small-leather-goods', 'description' => 'RFID passport folios, luggage tags, and executive tech organizers.', 'image_path' => '/demo-assets/folio-cognac.svg', 'is_featured' => false, 'sort_order' => 7],
        ];

        $cats = [];
        foreach ($categoriesData as $cd) {
            $cats[$cd['slug']] = Category::updateOrCreate(
                ['slug' => $cd['slug']],
                array_merge($cd, ['is_visible' => true, 'is_demo' => true])
            );
        }

        // 2. Curated Collections
        $collectionsData = [
            ['name' => 'Atelier Bestsellers', 'slug' => 'bestsellers', 'description' => 'Our most sought-after heritage silhouettes.', 'image_path' => '/demo-assets/briefcase-cognac.svg', 'type' => 'automatic', 'rules' => ['match' => 'all', 'conditions' => [['field' => 'is_featured', 'operator' => '=', 'value' => '1']]], 'is_featured' => true],
            ['name' => 'New Season Arrivals', 'slug' => 'new-arrivals', 'description' => 'Fresh from our Ahmedabad leather studio.', 'image_path' => '/demo-assets/cabin-roller-obsidian.svg', 'type' => 'automatic', 'rules' => ['match' => 'all', 'conditions' => [['field' => 'is_new', 'operator' => '=', 'value' => '1']]], 'is_featured' => true],
            ['name' => 'Executive Travel Edit', 'slug' => 'executive-travel', 'description' => 'Coordinated cabin luggage, weekender duffels, and transit folios.', 'image_path' => '/demo-assets/duffel-espresso.svg', 'type' => 'automatic', 'rules' => ['match' => 'all', 'conditions' => [['field' => 'price', 'operator' => '>=', 'value' => '9000']]], 'is_featured' => true],
        ];
        foreach ($collectionsData as $col) {
            Collection::updateOrCreate(['slug' => $col['slug']], array_merge($col, ['is_visible' => true, 'is_demo' => true]));
        }

        // 3. Flagship Luxury Products
        $productsData = [
            [
                'name' => 'The Sabarmati Attaché Briefcase',
                'slug' => 'sabarmati-attache-briefcase',
                'sku' => 'SBH-BRF-101',
                'category' => 'executive-briefcases',
                'product_type' => 'variable',
                'regular_price' => 18500,
                'sale_price' => 16490,
                'stock_quantity' => 24,
                'is_featured' => true,
                'is_trending' => true,
                'is_new' => false,
                'material' => 'Full-Grain Vegetable-Tanned Tuscan Bullhide',
                'dimensions' => '41 × 30 × 10 cm (Fits 16" MacBook Pro)',
                'weight_grams' => 1450,
                'image' => '/demo-assets/briefcase-cognac.svg',
                'short_description' => 'Hand-burnished full-grain leather boardroom briefcase with solid brushed brass hardware and trolley pass-through.',
                'variants' => [
                    ['name' => 'Saddle Cognac', 'sku' => 'SBH-BRF-101-COG', 'price' => 18500, 'sale_price' => 16490, 'stock' => 14, 'attrs' => ['Color' => 'Saddle Cognac']],
                    ['name' => 'Obsidian Black', 'sku' => 'SBH-BRF-101-BLK', 'price' => 18500, 'sale_price' => 16490, 'stock' => 10, 'attrs' => ['Color' => 'Obsidian Black']],
                ],
            ],
            [
                'name' => 'Voyager 55cm Cabin Spinner Pro',
                'slug' => 'voyager-55cm-cabin-spinner-pro',
                'sku' => 'SBH-LUG-201',
                'category' => 'cabin-luggage',
                'product_type' => 'variable',
                'regular_price' => 22900,
                'sale_price' => 19900,
                'stock_quantity' => 18,
                'is_featured' => true,
                'is_trending' => true,
                'is_new' => true,
                'material' => 'German Makrolon Polycarbonate + Bridle Leather Trim',
                'dimensions' => '55 × 38 × 23 cm (IATA Cabin Approved)',
                'weight_grams' => 3100,
                'image' => '/demo-assets/cabin-roller-obsidian.svg',
                'short_description' => 'Whisper-quiet 360° Japanese Hinomoto spinner wheels, dual TSA combination locks, and quick-access front laptop pocket.',
                'variants' => [
                    ['name' => 'Obsidian Black / Brass', 'sku' => 'SBH-LUG-201-BLK', 'price' => 22900, 'sale_price' => 19900, 'stock' => 11, 'attrs' => ['Color' => 'Obsidian Black']],
                    ['name' => 'Deep Olive / Tan', 'sku' => 'SBH-LUG-201-OLV', 'price' => 22900, 'sale_price' => 19900, 'stock' => 7, 'attrs' => ['Color' => 'Deep Olive']],
                ],
            ],
            [
                'name' => 'Heritage 48-Hour Weekender Holdall',
                'slug' => 'heritage-48-hour-weekender-holdall',
                'sku' => 'SBH-DUF-301',
                'category' => 'weekender-duffels',
                'product_type' => 'simple',
                'regular_price' => 21500,
                'sale_price' => null,
                'stock_quantity' => 12,
                'is_featured' => true,
                'is_trending' => true,
                'is_new' => false,
                'material' => 'Oil-Pull Full-Grain Buffalo Leather + Cotton Twill Lining',
                'dimensions' => '52 × 28 × 26 cm',
                'weight_grams' => 1850,
                'image' => '/demo-assets/duffel-espresso.svg',
                'short_description' => 'Generous cabin holdall featuring an isolated ventilated shoe tunnel, padded shoulder strap, and YKK Excella zippers.',
            ],
            [
                'name' => 'Aarya Sculpted Everyday Tote',
                'slug' => 'aarya-sculpted-everyday-tote',
                'sku' => 'SBH-TOT-401',
                'category' => 'architectural-totes',
                'product_type' => 'variable',
                'regular_price' => 14900,
                'sale_price' => 12990,
                'stock_quantity' => 20,
                'is_featured' => true,
                'is_trending' => false,
                'is_new' => true,
                'material' => 'Pebbled Nappa Calfskin with Suede Interior',
                'dimensions' => '38 × 31 × 14 cm',
                'weight_grams' => 980,
                'image' => '/demo-assets/tote-sand.svg',
                'short_description' => 'Architectural trapezium silhouette with suspended 15" laptop sleeve, key leash, and hand-painted Italian edge coat.',
                'variants' => [
                    ['name' => 'Alabaster Sand', 'sku' => 'SBH-TOT-401-SND', 'price' => 14900, 'sale_price' => 12990, 'stock' => 10, 'attrs' => ['Color' => 'Alabaster Sand']],
                    ['name' => 'Saddle Cognac', 'sku' => 'SBH-TOT-401-COG', 'price' => 14900, 'sale_price' => 12990, 'stock' => 10, 'attrs' => ['Color' => 'Saddle Cognac']],
                ],
            ],
            [
                'name' => 'Meridian Commuter Leather Backpack',
                'slug' => 'meridian-commuter-leather-backpack',
                'sku' => 'SBH-BPK-501',
                'category' => 'urban-backpacks',
                'product_type' => 'simple',
                'regular_price' => 16800,
                'sale_price' => 14950,
                'stock_quantity' => 15,
                'is_featured' => true,
                'is_trending' => true,
                'is_new' => true,
                'material' => 'Weatherproof Waxed Leather + Breathable Air-Mesh Back',
                'dimensions' => '44 × 31 × 16 cm',
                'weight_grams' => 1320,
                'image' => '/demo-assets/backpack-olive.svg',
                'short_description' => 'Clamshell 180° tech access, hidden RFID passport pocket, and luggage sleeve built for seamless airport-to-studio transit.',
            ],
            [
                'name' => 'Navrang Transit Crossbody Sling',
                'slug' => 'navrang-transit-crossbody-sling',
                'sku' => 'SBH-SLG-601',
                'category' => 'crossbody-slings',
                'product_type' => 'simple',
                'regular_price' => 7900,
                'sale_price' => 6990,
                'stock_quantity' => 30,
                'is_featured' => false,
                'is_trending' => true,
                'is_new' => true,
                'material' => 'Milled Full-Grain Nappa Leather + Magnetic Fidlock Buckle',
                'dimensions' => '26 × 16 × 8 cm (Fits iPad Mini)',
                'weight_grams' => 460,
                'image' => '/demo-assets/sling-obsidian.svg',
                'short_description' => 'Minimalist architectural sling with quick-release magnetic hardware and plush microfiber eyewear pocket.',
            ],
            [
                'name' => 'Diplomat RFID Travel & Passport Folio',
                'slug' => 'diplomat-rfid-travel-passport-folio',
                'sku' => 'SBH-SLG-701',
                'category' => 'small-leather-goods',
                'product_type' => 'simple',
                'regular_price' => 4800,
                'sale_price' => null,
                'stock_quantity' => 45,
                'is_featured' => false,
                'is_trending' => false,
                'is_new' => false,
                'material' => 'Vegetable-Tanned Bridle Leather + RFID Shielding',
                'dimensions' => '22 × 12 × 2.2 cm',
                'weight_grams' => 210,
                'image' => '/demo-assets/folio-cognac.svg',
                'short_description' => 'Holds two passports, boarding passes, dual SIM cards, currency notes, and a brass travel pen.',
            ],
            [
                'name' => 'Grand Continental 75cm Check-In Trunk',
                'slug' => 'grand-continental-75cm-trunk',
                'sku' => 'SBH-LUG-205',
                'category' => 'cabin-luggage',
                'product_type' => 'simple',
                'regular_price' => 31500,
                'sale_price' => 27900,
                'stock_quantity' => 9,
                'is_featured' => true,
                'is_trending' => false,
                'is_new' => true,
                'material' => 'Anodized Corner Guards + Makrolon Shell + Leather Handles',
                'dimensions' => '75 × 48 × 31 cm',
                'weight_grams' => 4700,
                'image' => '/demo-assets/cabin-roller-obsidian.svg',
                'short_description' => 'Long-haul expedition trunk engineered with deep 70/30 packing split, compression dividers, and reinforced corner armour.',
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $idx => $pd) {
            $cat = $cats[$pd['category']] ?? null;
            $prod = Product::updateOrCreate(
                ['slug' => $pd['slug']],
                [
                    'brand_id' => $brand->id,
                    'primary_category_id' => $cat?->id,
                    'name' => $pd['name'],
                    'sku' => $pd['sku'],
                    'hsn_code' => '4202',
                    'product_type' => $pd['product_type'],
                    'status' => 'published',
                    'visibility' => 'visible',
                    'published_at' => now()->subDays(15 - $idx),
                    'short_description' => $pd['short_description'],
                    'description' => '<p>'.$pd['short_description'].'</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>',
                    'regular_price' => $pd['regular_price'],
                    'sale_price' => $pd['sale_price'],
                    'tax_class' => 'standard',
                    'manage_stock' => true,
                    'stock_quantity' => $pd['stock_quantity'],
                    'low_stock_threshold' => 4,
                    'stock_status' => 'in_stock',
                    'weight_grams' => $pd['weight_grams'],
                    'featured_image' => $pd['image'],
                    'specifications' => [
                        ['label' => 'Primary Material', 'value' => $pd['material']],
                        ['label' => 'Dimensions', 'value' => $pd['dimensions']],
                        ['label' => 'Hardware', 'value' => 'Solid Brushed Brass & YKK Excella Zippers'],
                        ['label' => 'Warranty', 'value' => '5-Year Craftsmanship & Hardware Warranty'],
                        ['label' => 'Origin', 'value' => 'Handcrafted in Ahmedabad, India'],
                    ],
                    'tags' => ['full-grain-leather', 'handcrafted', 'travel-atelier'],
                    'is_featured' => $pd['is_featured'],
                    'is_new' => $pd['is_new'],
                    'is_trending' => $pd['is_trending'],
                    'sales_count' => 35 + ($idx * 8),
                    'views_count' => 240 + ($idx * 35),
                    'rating_avg' => 4.90,
                    'rating_count' => 12 + ($idx * 3),
                    'is_demo' => true,
                ]
            );

            if ($cat) {
                $prod->categories()->syncWithoutDetaching([$cat->id]);
            }

            ProductImage::updateOrCreate(
                ['product_id' => $prod->id, 'is_primary' => true],
                ['path' => $pd['image'], 'alt_text' => $prod->name, 'sort_order' => 0]
            );

            if (! empty($pd['variants'])) {
                foreach ($pd['variants'] as $vIdx => $vd) {
                    ProductVariant::updateOrCreate(
                        ['sku' => $vd['sku']],
                        [
                            'product_id' => $prod->id,
                            'name' => $vd['name'],
                            'option_values' => $vd['attrs'],
                            'regular_price' => $vd['price'],
                            'sale_price' => $vd['sale_price'],
                            'stock_quantity' => $vd['stock'],
                            'is_active' => true,
                            'sort_order' => $vIdx,
                        ]
                    );
                }
            }

            ProductReview::updateOrCreate(
                ['product_id' => $prod->id, 'reviewer_email' => 'collector'.$idx.'@example.com'],
                [
                    'reviewer_name' => ['Vikramaditya Mehta', 'Ananya Rao', 'Kabir Malhotra', 'Nandini Shah'][$idx % 4],
                    'rating' => 5,
                    'title' => 'Extraordinary leather & finish',
                    'comment' => 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.',
                    'is_verified_purchase' => true,
                    'status' => 'approved',
                    'is_demo' => true,
                ]
            );

            $createdProducts[] = $prod;
        }

        // Cross-sell & related links
        if (count($createdProducts) >= 7) {
            ProductRelation::updateOrCreate([
                'product_id' => $createdProducts[0]->id,
                'related_product_id' => $createdProducts[6]->id,
                'relation_type' => 'cross_sell',
            ], ['sort_order' => 1]);
            ProductRelation::updateOrCreate([
                'product_id' => $createdProducts[0]->id,
                'related_product_id' => $createdProducts[1]->id,
                'relation_type' => 'related',
            ], ['sort_order' => 1]);
        }

        // 4. Coupons, Flash Sale & Promotional Banner
        Coupon::updateOrCreate(['code' => 'ATELIER10'], [
            'name' => 'First Order 10% Privilege',
            'description' => '10% off across all full-grain leather & luggage pieces.',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 3000,
            'is_active' => true,
            'is_demo' => true,
        ]);
        Coupon::updateOrCreate(['code' => 'TRAVEL1500'], [
            'name' => '₹1,500 Executive Travel Grant',
            'description' => 'Flat ₹1,500 off on orders above ₹15,000.',
            'type' => 'fixed_amount',
            'value' => 1500,
            'min_order_amount' => 15000,
            'is_active' => true,
            'is_demo' => true,
        ]);

        FlashSale::updateOrCreate(['slug' => 'atelier-travel-week'], [
            'name' => 'The Grand Travel Week Edit',
            'subtitle' => 'Limited-edition cabin spinners & boardroom briefcases at special atelier pricing.',
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'product_ids' => collect($createdProducts)->take(4)->pluck('id')->all(),
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(14),
            'is_active' => true,
            'show_countdown' => true,
            'is_demo' => true,
        ]);

        PromotionalBanner::updateOrCreate(['name' => 'Shop Header Privilege'], [
            'placement' => 'shop_top',
            'title' => 'Complimentary Bespoke Blind-Debossed Monogramming on All Briefcases & Folios',
            'cta_text' => 'Contact Concierge',
            'cta_url' => '/contact',
            'is_active' => true,
            'is_demo' => true,
        ]);

        // 5. Editorial Journal Posts
        $posts = [
            [
                'title' => 'Why Full-Grain Vegetable-Tanned Leather Ages Like Architecture',
                'slug' => 'why-full-grain-vegetable-tanned-leather-ages-like-architecture',
                'category_name' => 'Craftsmanship',
                'featured_image' => '/demo-assets/atelier-hero.svg',
                'reading_time_minutes' => 5,
                'is_featured' => true,
                'excerpt' => 'Unlike corrected-grain hides coated in synthetic polyurethane, genuine full-grain vegetable-tanned leather retains every natural fibre.',
                'content' => '<p>At Sanjay Bag House in Ahmedabad, every hide is selected from the uppermost uncut layer of the dermis — where fibre density and tensile strength peak.</p><p>Over months of airport lounges, monsoon commutes, and boardroom tables, natural oils migrate through the hide to form an unmistakable burnished patina unique to its owner.</p>',
            ],
            [
                'title' => 'The Art of Packing a 48-Hour Cabin Holdall Without Creasing a Suit',
                'slug' => 'art-of-packing-48-hour-cabin-holdall',
                'category_name' => 'Travel Rituals',
                'featured_image' => '/demo-assets/duffel-espresso.svg',
                'reading_time_minutes' => 4,
                'is_featured' => false,
                'excerpt' => 'How structured base gussets and isolated shoe tunnels transform short-haul business travel.',
                'content' => '<p>Place footwear inside the side-zipped tunnel first to anchor the centre of gravity, lay knitwear flat across the base, and fold tailored jackets inside-out along the shoulder seam on top.</p>',
            ],
        ];
        foreach ($posts as $bp) {
            BlogPost::updateOrCreate(['slug' => $bp['slug']], array_merge($bp, [
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'is_demo' => true,
            ]));
        }

        // 6. Seed Default 11-Section Luxury Homepage Builder Layout
        app(BuilderService::class)->seedDefaultHomeLayout();
        PageSection::where('page_key', 'home')->where('section_type', 'hero_fullscreen')->update([
            'is_demo' => true,
        ]);

        // 7. Sample Demo Customer & Demo Orders (for immediate BI Dashboard metrics)
        if (! Order::where('is_demo', true)->exists() && count($createdProducts) >= 3) {
            $demoCustomer = User::updateOrCreate(
                ['email' => 'aarav.patel@example.com'],
                [
                    'name' => 'Aarav Patel',
                    'phone' => '+91 98251 44100',
                    'password' => 'Customer@12345',
                    'is_admin' => false,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            $sampleOrders = [
                ['num' => 'SBH-20261128-DEMO1', 'inv' => 'INV-2026-00001', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 3, 'prod' => $createdProducts[0]],
                ['num' => 'SBH-20261130-DEMO2', 'inv' => 'INV-2026-00002', 'status' => 'shipped', 'pay' => 'paid', 'days_ago' => 1, 'prod' => $createdProducts[1]],
                ['num' => 'SBH-20261201-DEMO3', 'inv' => 'INV-2026-00003', 'status' => 'confirmed', 'pay' => 'pending', 'days_ago' => 0, 'prod' => $createdProducts[2]],
            ];

            foreach ($sampleOrders as $so) {
                $price = $so['prod']->effectivePrice();
                $tax = round($price * 0.18, 2);
                $ord = Order::create([
                    'order_number' => $so['num'],
                    'invoice_number' => $so['inv'],
                    'user_id' => $demoCustomer->id,
                    'status' => $so['status'],
                    'payment_status' => $so['pay'],
                    'shipping_status' => $so['status'] === 'delivered' ? 'delivered' : ($so['status'] === 'shipped' ? 'in_transit' : 'unfulfilled'),
                    'customer_name' => $demoCustomer->name,
                    'customer_email' => $demoCustomer->email,
                    'customer_phone' => $demoCustomer->phone,
                    'billing_address' => ['recipient_name' => 'Aarav Patel', 'line1' => '14 Judges Bungalow Road, Bodakdev', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380054', 'country_code' => 'IN'],
                    'shipping_address' => ['recipient_name' => 'Aarav Patel', 'line1' => '14 Judges Bungalow Road, Bodakdev', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380054', 'country_code' => 'IN'],
                    'currency' => 'INR',
                    'subtotal' => $price,
                    'tax_total' => $tax,
                    'tax_breakdown' => ['mode' => 'CGST_SGST', 'rate' => 18, 'cgst' => round($tax / 2, 2), 'sgst' => round($tax / 2, 2), 'igst' => 0],
                    'grand_total' => $price + $tax,
                    'payment_method_code' => $so['pay'] === 'paid' ? 'manual_bank' : 'cod',
                    'payment_method_title' => $so['pay'] === 'paid' ? 'Corporate Bank / UPI' : 'Cash on Delivery',
                    'shipping_method_name' => 'Gujarat Express Insured',
                    'is_demo' => true,
                    'placed_at' => now()->subDays($so['days_ago']),
                ]);

                OrderItem::create([
                    'order_id' => $ord->id,
                    'product_id' => $so['prod']->id,
                    'product_name' => $so['prod']->name,
                    'sku' => $so['prod']->sku,
                    'hsn_code' => '4202',
                    'quantity' => 1,
                    'unit_price' => $price,
                    'tax_rate' => 18,
                    'tax_amount' => $tax,
                    'line_total' => $price + $tax,
                ]);

                OrderTimeline::create([
                    'order_id' => $ord->id,
                    'status_to' => $so['status'],
                    'title' => 'Order '.ucfirst($so['status']),
                    'note' => 'Seeded luxury showcase order.',
                    'is_customer_visible' => true,
                    'created_at' => now()->subDays($so['days_ago']),
                ]);
            }
        }
    }

    private function generateLuxuryDemoArtwork(): void
    {
        $dir = public_path('demo-assets');
        File::ensureDirectoryExists($dir);

        $artworks = [
            'briefcase-cognac.svg' => ['#FAF7F2', '#8B5A2B', '#6A411B', 'THE SABARMATI ATTACHÉ', 'briefcase'],
            'cabin-roller-obsidian.svg' => ['#F4F3EF', '#1F1F1D', '#B88A44', 'VOYAGER 55CM SPINNER', 'luggage'],
            'duffel-espresso.svg' => ['#F8F5F0', '#3E2518', '#C49652', '48H HERITAGE HOLDALL', 'duffel'],
            'tote-sand.svg' => ['#F5F2EC', '#C9B9A3', '#8B6538', 'AARYA SCULPTED TOTE', 'tote'],
            'backpack-olive.svg' => ['#F3F4EF', '#3A4436', '#B08543', 'MERIDIAN BACKPACK', 'backpack'],
            'sling-obsidian.svg' => ['#F6F5F2', '#232321', '#C89B54', 'NAVRANG TRANSIT SLING', 'sling'],
            'folio-cognac.svg' => ['#FAF6F0', '#96602E', '#D1A661', 'DIPLOMAT RFID FOLIO', 'folio'],
            'atelier-hero.svg' => ['#181512', '#9A6533', '#D4A86A', 'SANJAY BAG HOUSE ATELIER', 'hero'],
        ];

        foreach ($artworks as $filename => [$bg, $leather, $brass, $caption, $shape]) {
            $textCol = $shape === 'hero' ? '#F5EFE6' : '#2A241E';
            $svg = $this->renderBagSvg($bg, $leather, $brass, $textCol, $caption, $shape);
            File::put($dir.'/'.$filename, $svg);
        }
    }

    private function renderBagSvg(string $bg, string $leather, string $brass, string $textCol, string $caption, string $shape): string
    {
        $illustration = match ($shape) {
            'luggage' => "<rect x='290' y='130' width='220' height='310' rx='26' fill='{$leather}'/><rect x='355' y='75' width='90' height='60' rx='8' fill='none' stroke='{$brass}' stroke-width='8'/><line x1='320' y1='190' x2='480' y2='190' stroke='{$brass}' stroke-width='2' opacity='0.5'/><line x1='320' y1='260' x2='480' y2='260' stroke='{$brass}' stroke-width='2' opacity='0.5'/><line x1='320' y1='330' x2='480' y2='330' stroke='{$brass}' stroke-width='2' opacity='0.5'/><circle cx='325' cy='458' r='16' fill='{$brass}'/><circle cx='475' cy='458' r='16' fill='{$brass}'/>",
            'duffel' => "<path d='M210 230 Q220 185 280 185 L520 185 Q580 185 590 230 L605 400 Q605 430 570 430 L230 430 Q195 430 195 400 Z' fill='{$leather}'/><path d='M320 185 Q320 115 400 115 Q480 115 480 185' fill='none' stroke='{$leather}' stroke-width='16'/><rect x='335' y='185' width='18' height='245' fill='{$brass}' opacity='0.75'/><rect x='447' y='185' width='18' height='245' fill='{$brass}' opacity='0.75'/>",
            'tote' => "<polygon points='230,190 570,190 530,435 270,435' fill='{$leather}'/><path d='M325 190 Q325 100 400 100 Q475 100 475 190' fill='none' stroke='{$leather}' stroke-width='14'/><circle cx='325' cy='205' r='7' fill='{$brass}'/><circle cx='475' cy='205' r='7' fill='{$brass}'/>",
            'backpack' => "<path d='M280 210 Q280 135 400 135 Q520 135 520 210 L530 430 Q530 450 505 450 L295 450 Q270 450 270 430 Z' fill='{$leather}'/><rect x='310' y='300' width='180' height='115' rx='16' fill='none' stroke='{$brass}' stroke-width='3'/><path d='M365 135 Q400 95 435 135' fill='none' stroke='{$brass}' stroke-width='8'/>",
            'sling' => "<rect x='250' y='220' width='300' height='170' rx='36' fill='{$leather}'/><line x1='270' y1='285' x2='530' y2='285' stroke='{$brass}' stroke-width='4'/><rect x='382' y='273' width='36' height='24' rx='5' fill='{$brass}'/>",
            'folio' => "<rect x='285' y='145' width='230' height='310' rx='18' fill='{$leather}'/><rect x='303' y='163' width='194' height='274' rx='12' fill='none' stroke='{$brass}' stroke-width='2' stroke-dasharray='6 5'/><circle cx='485' cy='300' r='9' fill='{$brass}'/>",
            default => "<rect x='225' y='185' width='350' height='245' rx='20' fill='{$leather}'/><path d='M340 185 Q340 130 400 130 Q460 130 460 185' fill='none' stroke='{$leather}' stroke-width='15'/><path d='M225 195 L400 295 L575 195' fill='none' stroke='{$brass}' stroke-width='3' opacity='0.7'/><rect x='382' y='272' width='36' height='32' rx='6' fill='{$brass}'/>",
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600">
  <rect width="800" height="600" fill="{$bg}"/>
  <circle cx="400" cy="295" r="215" fill="{$brass}" opacity="0.08"/>
  {$illustration}
  <text x="400" y="530" text-anchor="middle" font-family="Georgia, serif" font-size="16" letter-spacing="4" fill="{$textCol}" opacity="0.85">{$caption}</text>
  <text x="400" y="556" text-anchor="middle" font-family="sans-serif" font-size="10" letter-spacing="3" fill="{$brass}">HANDCRAFTED FULL-GRAIN LEATHER · AHMEDABAD</text>
</svg>
SVG;
    }
}
