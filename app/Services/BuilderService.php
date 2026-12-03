<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\BuilderRevision;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Faq;
use App\Models\FlashSale;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SectionTemplate;
use Illuminate\Support\Facades\DB;

class BuilderService
{
    public function sectionCatalog(): array
    {
        return [
            'hero_fullscreen' => [
                'label' => 'Full-Screen Hero Banner',
                'group' => 'Hero & Headers',
                'variants' => ['centered' => 'Centered Editorial', 'left_editorial' => 'Left Atelier', 'bottom_overlay' => 'Bottom Cinema'],
                'defaults' => [
                    'eyebrow' => 'New Season Flagship Atelier',
                    'title' => 'Vibrant Craft for Remarkable Journeys',
                    'subtitle' => 'Hand-burnished Tuscan leather bags, sapphire cabin spinners, and architectural carry handcrafted in Ahmedabad.',
                    'image_url' => '/demo-assets/atelier-hero.jpg',
                    'cta_text' => 'Explore Collection',
                    'cta_url' => '/shop',
                    'secondary_cta_text' => 'Our Craftsmanship',
                    'secondary_cta_url' => '/page/about-us',
                ],
            ],
            'hero_slider' => [
                'label' => 'Multi-Poster Hero Slider',
                'group' => 'Hero & Headers',
                'variants' => ['cinematic' => 'Cinematic Full-Width', 'editorial_split' => 'Editorial Split', 'minimal' => 'Minimal Framed'],
                'defaults' => [
                    'slides' => [
                        ['eyebrow' => 'Campaign 01 // Boardroom Atelier', 'badge' => 'CODE ATELIER10 • 10% OFF', 'title' => 'Executive Craft in Full-Grain Hide', 'subtitle' => 'Hand-burnished Tuscan leather briefcases and 48-hour holdalls crafted in Ahmedabad.', 'cta_text' => 'Shop Briefcases', 'cta_url' => '/shop', 'image_url' => '/demo-assets/posters/poster-heritage-atelier.jpg'],
                        ['eyebrow' => 'Campaign 02 // Private Lounge Transit', 'badge' => '5-YEAR STRUCTURAL WARRANTY', 'title' => 'Silent 360° Cabin & Continental Trunks', 'subtitle' => 'German polycarbonate shells trimmed in vegetable-tanned leather with TSA-008 locks.', 'cta_text' => 'Explore Luggage', 'cta_url' => '/shop', 'image_url' => '/demo-assets/posters/poster-grand-tour-luggage.jpg'],
                        ['eyebrow' => 'Campaign 03 // Urban Movement', 'badge' => 'WATER-RESISTANT WAXED CANVAS', 'title' => 'Architectural Everyday Backpacks & Totes', 'subtitle' => 'Engineered for 16-inch workstations, monsoon commutes, and effortless daily carry.', 'cta_text' => 'Shop Everyday Carry', 'cta_url' => '/shop', 'image_url' => '/demo-assets/posters/poster-commuter-rucksack.jpg'],
                        ['eyebrow' => 'Campaign 04 // Bespoke Commissions', 'badge' => 'COMPLIMENTARY MONOGRAMMING', 'title' => 'Corporate & VIP Luxury Gifting Suites', 'subtitle' => 'Custom hot-foil initials, rigid presentation boxes, and bespoke enterprise editions.', 'cta_text' => 'Concierge Gifting', 'cta_url' => '/contact', 'image_url' => '/demo-assets/posters/poster-corporate-bespoke.jpg'],
                    ],
                ],
            ],
            'poster_carousel' => [
                'label' => 'Sliding Campaign Posters Gallery',
                'group' => 'Promotions & Urgency',
                'variants' => ['cinema_rail' => 'Sliding Cinema Posters', 'dual_billboard' => '2-Up Campaign Billboards'],
                'defaults' => [
                    'eyebrow' => 'Seasonal Lookbook Posters',
                    'title' => 'Campaign Editions',
                    'subtitle' => 'Slide through our seasonal studio posters, limited colourways, and private privileges.',
                    'slides' => [
                        [
                            'tag' => 'EDITION 01 // HERITAGE LEATHER',
                            'offer' => 'CODE ATELIER10',
                            'title' => 'The Boardroom & Weekender Edit',
                            'subtitle' => 'Full-grain cognac attachés & espresso cabin holdalls.',
                            'image_url' => '/demo-assets/posters/poster-heritage-atelier.jpg',
                            'cta_text' => 'Shop Leather Edit',
                            'cta_url' => '/shop',
                        ],
                        [
                            'tag' => 'EDITION 02 // FIRST-CLASS TRANSIT',
                            'offer' => 'SILENT HINOMOTO® 360°',
                            'title' => 'Obsidian Hard-Shell Travel Suite',
                            'subtitle' => 'Cabin 55cm & Continental 75cm trunks built for 50,000+ air miles.',
                            'image_url' => '/demo-assets/posters/poster-grand-tour-luggage.jpg',
                            'cta_text' => 'Shop Travel Trunks',
                            'cta_url' => '/collection/bestsellers',
                        ],
                        [
                            'tag' => 'EDITION 03 // MODERN COMMUTE',
                            'offer' => 'NEW SEASON DROP',
                            'title' => 'Waxed Canvas & Sculpted Totes',
                            'subtitle' => 'Featherlight silhouettes with padded laptop vaults and brass hardware.',
                            'image_url' => '/demo-assets/posters/poster-commuter-rucksack.jpg',
                            'cta_text' => 'Explore Daily Carry',
                            'cta_url' => '/shop',
                        ],
                        [
                            'tag' => 'EDITION 04 // PRIVATE ATELIER',
                            'offer' => 'FREE BLIND EMBOSSING',
                            'title' => 'Bespoke Monogram & Corporate Suites',
                            'subtitle' => 'Tailored executive gifting for leadership summits, weddings & VIP milestones.',
                            'image_url' => '/demo-assets/posters/poster-corporate-bespoke.jpg',
                            'cta_text' => 'Enquire With Concierge',
                            'cta_url' => '/contact',
                        ],
                    ],
                ],
            ],
            'hero_split' => [
                'label' => 'Split Hero Banner',
                'group' => 'Hero & Headers',
                'variants' => ['image_right' => 'Visual Right', 'image_left' => 'Visual Left', 'overlap' => 'Editorial Overlap'],
                'defaults' => [
                    'eyebrow' => 'Limited Release',
                    'title' => 'Sculpted Silhouettes, Timeless Patina',
                    'subtitle' => 'Every stitch is tension-calibrated in our studio for decades of daily carry.',
                    'image_url' => '/demo-assets/duffel-espresso.jpg',
                    'cta_text' => 'Discover Now',
                    'cta_url' => '/shop',
                ],
            ],
            'hero_video' => [
                'label' => 'Video Hero Section',
                'group' => 'Hero & Headers',
                'variants' => ['ambient_loop' => 'Ambient Full-Bleed', 'framed_cinema' => 'Framed Cinema'],
                'defaults' => [
                    'eyebrow' => 'Inside The Studio',
                    'title' => 'Crafted Without Compromise',
                    'subtitle' => 'Motion resilience tested across 50,000 miles of real-world transit.',
                    'video_url' => '',
                    'image_url' => '',
                    'cta_text' => 'Shop The Lineup',
                    'cta_url' => '/shop',
                ],
            ],
            'promo_banner' => [
                'label' => 'Promotional Banner',
                'group' => 'Promotions & Urgency',
                'variants' => ['luxury_card' => 'Luxury Callout Card', 'ribbon' => 'Slim Editorial Ribbon', 'split_offer' => 'Split Offer'],
                'defaults' => [
                    'eyebrow' => 'Private Privilege',
                    'title' => 'Complimentary Monogramming & Express Insured Delivery',
                    'subtitle' => 'Available on flagship travel & executive orders.',
                    'badge' => 'LIMITED PRIVILEGE',
                    'cta_text' => 'Claim Offer',
                    'cta_url' => '/shop',
                ],
            ],
            'featured_products' => [
                'label' => 'Featured Products',
                'group' => 'Merchandising',
                'variants' => ['grid_4' => '4-Column Editorial Grid', 'grid_3' => '3-Column Gallery', 'editorial_spotlight' => 'Spotlight + Grid'],
                'defaults' => ['eyebrow' => 'Curated Selection', 'title' => 'Atelier Icons', 'subtitle' => 'Signature silhouettes selected by our master leatherworkers.', 'limit' => 4, 'cta_text' => 'View All', 'cta_url' => '/shop'],
            ],
            'trending_products' => [
                'label' => 'Trending Products',
                'group' => 'Merchandising',
                'variants' => ['grid_4' => '4-Column Grid', 'horizontal_scroll' => 'Interactive Rail'],
                'defaults' => ['eyebrow' => 'Most Coveted', 'title' => 'Trending Now', 'subtitle' => 'Pieces gaining momentum among discerning travellers.', 'limit' => 4],
            ],
            'new_arrivals' => [
                'label' => 'New Arrivals',
                'group' => 'Merchandising',
                'variants' => ['grid_4' => '4-Column Drop', 'lookbook_row' => 'Lookbook Row'],
                'defaults' => ['eyebrow' => 'Just Landed', 'title' => 'New Season Releases', 'subtitle' => 'Fresh colorways and next-generation travel architecture.', 'limit' => 4],
            ],
            'best_sellers' => [
                'label' => 'Best Sellers',
                'group' => 'Merchandising',
                'variants' => ['ranked_grid' => 'Ranked Edition Grid', 'grid_4' => 'Classic 4-Column'],
                'defaults' => ['eyebrow' => 'Client Favorites', 'title' => 'Enduring Best Sellers', 'subtitle' => 'Proven companions with thousands of five-star miles.', 'limit' => 4],
            ],
            'product_carousel' => [
                'label' => 'Product Carousel',
                'group' => 'Merchandising',
                'variants' => ['cards_rail' => 'Interactive Cards Rail', 'minimal_rail' => 'Minimal Gallery Rail'],
                'defaults' => ['eyebrow' => 'Swipe Collection', 'title' => 'Travel Essentials', 'limit' => 6, 'category_id' => null],
            ],
            'product_grid' => [
                'label' => 'Custom Product Grid',
                'group' => 'Merchandising',
                'variants' => ['grid_4' => '4 Columns', 'grid_3' => '3 Columns', 'compact_5' => '5 Compact Columns'],
                'defaults' => ['eyebrow' => 'Complete Lineup', 'title' => 'Explore The Catalog', 'limit' => 8, 'category_id' => null],
            ],
            'category_showcase' => [
                'label' => 'Category Showcase',
                'group' => 'Taxonomy & Bento',
                'variants' => ['portrait_4' => '4 Portrait Cards', 'editorial_3' => '3 Tall Editorial Cards', 'circle_icons' => 'Minimalist Icons'],
                'defaults' => ['eyebrow' => 'Shop By Department', 'title' => 'Tailored For Every Destination', 'limit' => 4],
            ],
            'collection_grid' => [
                'label' => 'Curated Collection Grid',
                'group' => 'Taxonomy & Bento',
                'variants' => ['split_2' => '2-Up Dual Feature', 'cards_3' => '3-Up Curated Capsules'],
                'defaults' => ['eyebrow' => 'Capsules', 'title' => 'Seasonal Curations', 'limit' => 3],
            ],
            'bento_showcase' => [
                'label' => 'Apple-Style Bento Grid',
                'group' => 'Taxonomy & Bento',
                'variants' => ['asymmetric_4' => 'Asymmetric 4-Tile Bento', 'hero_bento_5' => '5-Tile Architectural Bento'],
                'defaults' => [
                    'eyebrow' => 'Design Language',
                    'title' => 'Obsessive Engineering Inside & Out',
                    'tiles' => [
                        ['tag' => 'SHELL ARCHITECTURE', 'title' => '3-Layer German Polycarbonate', 'desc' => 'Featherlight impact absorption built for international transit.', 'span' => 'wide', 'url' => '/shop', 'image_url' => ''],
                        ['tag' => 'SILENT GLIDE', 'title' => '360° Japanese Spinner Wheels', 'desc' => 'Whisper-quiet precision bearings across marble and cobblestone.', 'span' => 'normal', 'url' => '/shop', 'image_url' => ''],
                        ['tag' => 'ARTISAN HIDE', 'title' => 'Full-Grain Vegetable Tanned Leather', 'desc' => 'Develops a rich bespoke patina unique to every journey.', 'span' => 'normal', 'url' => '/shop', 'image_url' => ''],
                        ['tag' => 'SECURITY', 'title' => 'Integrated TSA-008 Dual Locks', 'desc' => 'Flush-mounted anodized aluminum hardware for effortless inspection.', 'span' => 'wide', 'url' => '/shop', 'image_url' => ''],
                    ],
                ],
            ],
            'brand_showcase' => [
                'label' => 'Brand Showcase',
                'group' => 'Taxonomy & Bento',
                'variants' => ['bordered_grid' => 'Architectural Grid', 'minimal_logos' => 'Minimalist Strip'],
                'defaults' => ['eyebrow' => 'House & Partners', 'title' => 'Trusted Heritage Labels'],
            ],
            'editorial_story' => [
                'label' => 'Storytelling / Editorial Craft',
                'group' => 'Editorial & Content',
                'variants' => ['centered_manifesto' => 'Centered Manifesto', 'magazine_columns' => '2-Column Magazine'],
                'defaults' => [
                    'eyebrow' => 'The House Philosophy',
                    'title' => 'True Luxury Is Measured in Decades, Not Seasons',
                    'body' => 'Every piece begins on our cutting tables with hand-graded hides, solid brass hardware, and reinforced stress points engineered to outlast fleeting trends.',
                    'signature' => 'Atelier Design Studio',
                ],
            ],
            'image_with_text' => [
                'label' => 'Image With Text',
                'group' => 'Editorial & Content',
                'variants' => ['image_left' => 'Image Left / Text Right', 'image_right' => 'Text Left / Image Right', 'floating_card' => 'Floating Glass Card'],
                'defaults' => [
                    'eyebrow' => 'Bespoke Detailing',
                    'title' => 'Organized Interiors for Effortless Packing',
                    'body' => 'Compression pads, dedicated laptop vaults, and water-resistant compartments keep every garment crisp.',
                    'image_url' => '',
                    'cta_text' => 'Explore Details',
                    'cta_url' => '/shop',
                ],
            ],
            'countdown_offer' => [
                'label' => 'Countdown Flash Offer',
                'group' => 'Promotions & Urgency',
                'variants' => ['dark_luxury' => 'Obsidian Gold Countdown', 'split_product' => 'Split Feature Countdown'],
                'defaults' => [
                    'eyebrow' => 'Limited Time Vault',
                    'title' => 'Private Seasonal Privilege Event',
                    'subtitle' => 'Exclusive savings on select travel systems before the timer expires.',
                    'ends_at' => now()->addDays(5)->toIso8601String(),
                    'discount_badge' => 'UP TO 25% OFF',
                    'cta_text' => 'Access Event',
                    'cta_url' => '/shop',
                ],
            ],
            'testimonials' => [
                'label' => 'Client Testimonials',
                'group' => 'Social Proof',
                'variants' => ['cards_3' => '3 Luxury Quote Cards', 'editorial_quotes' => 'Large Editorial Quotes'],
                'defaults' => [
                    'eyebrow' => 'Client Voices',
                    'title' => 'Carried Across Six Continents',
                    'items' => [
                        ['quote' => 'After 40 flights this year, the cabin trolley still glides like day one and draws compliments in every lounge.', 'author' => 'Aarav Mehta', 'role' => 'Managing Partner, Mumbai', 'rating' => 5],
                        ['quote' => 'The leather briefcase holds my 16-inch workstation effortlessly while looking unmistakably bespoke.', 'author' => 'Riya Kapoor', 'role' => 'Creative Director, Bengaluru', 'rating' => 5],
                        ['quote' => 'Packaging, brass hardware, stitching — everything rivals European houses at three times the price.', 'author' => 'Vikramaditya Shah', 'role' => 'Architect, Ahmedabad', 'rating' => 5],
                    ],
                ],
            ],
            'awards_recognition' => [
                'label' => 'Awards & Heritage Laurels',
                'group' => 'Social Proof',
                'variants' => ['laurel_grid' => 'Golden Laurel Showcase', 'editorial_ledger' => 'Numbered Honours Ledger'],
                'defaults' => [
                    'eyebrow' => '40 Years of Acclaim // Est. 1986',
                    'title' => 'Awards & Craft Laurels',
                    'subtitle' => 'Recognized across India for uncompromising full-grain leatherwork, travel engineering, and bespoke corporate craftsmanship.',
                    'stats' => [
                        ['value' => '1986', 'label' => 'Founded in Ahmedabad'],
                        ['value' => '14+', 'label' => 'Design & Craft Honours'],
                        ['value' => '1.8L+', 'label' => 'Pieces Crafted & Carried'],
                        ['value' => '4.9 ★', 'label' => 'Verified Client Rating'],
                    ],
                    'items' => [
                        [
                            'year' => '2026',
                            'badge' => 'GOLD LAUREL',
                            'title' => 'Indian Luxury Leather & Carry Excellence',
                            'issuer' => 'National Design & Craft Guild',
                            'desc' => 'Honoured for hand-burnished vegetable-tanned boardroom attachés and architectural silhouette durability.',
                        ],
                        [
                            'year' => '2025',
                            'badge' => 'FLAGSHIP HONOUR',
                            'title' => 'Most Trusted Heritage Luggage House — West India',
                            'issuer' => 'Gujarat Retail & Hospitality Leadership Forum',
                            'desc' => 'Awarded for four decades of multi-generational client trust, 5-year structural warranty care, and cabin innovation.',
                        ],
                        [
                            'year' => '2024',
                            'badge' => 'SUSTAINABILITY SEAL',
                            'title' => 'Responsible Tannery & Zero-Chrome Craftsmanship',
                            'issuer' => 'Artisan Material Standards Council',
                            'desc' => 'Certified small-batch vegetable tanning, solid recyclable brass hardware, and lifetime repairability.',
                        ],
                        [
                            'year' => '2023',
                            'badge' => 'ENTERPRISE CHOICE',
                            'title' => 'Bespoke Corporate & Diplomatic Gifting Partner',
                            'issuer' => 'India Executive Summit Awards',
                            'desc' => 'Recognized for custom monogrammed leadership kits delivered to Fortune-listed boards and private family offices.',
                        ],
                    ],
                ],
            ],
            'our_clients' => [
                'label' => 'Our Clients & Corporate Partners',
                'group' => 'Social Proof',
                'variants' => ['marquee_and_stories' => 'Partner Emblem Grid + Collector Stories', 'logos_only' => 'Institutional Partner Matrix'],
                'defaults' => [
                    'eyebrow' => 'Trusted By Leaders & Institutions',
                    'title' => 'Our Clients & Partners',
                    'subtitle' => 'From private aviation lounges and luxury palace hotels to leading architects, founders, and corporate boards across India.',
                    'cta_text' => 'Corporate & Bulk Gifting Concierge',
                    'cta_url' => '/contact',
                    'clients' => [
                        ['initials' => 'SEA', 'name' => 'Sabarmati Executive Aviation', 'sector' => 'Private Charter & Crew Luggage', 'location' => 'Ahmedabad · Mumbai', 'commissioned' => '420+ Cabin Suites'],
                        ['initials' => 'HPH', 'name' => 'Heritage Palace Hotels', 'sector' => 'Luxury Hospitality Concierge', 'location' => 'Udaipur · Jaipur', 'commissioned' => 'Bespoke VIP Welcome Kits'],
                        ['initials' => 'AFP', 'name' => 'Apex FinCorp Private Wealth', 'sector' => 'Boardroom & Partner Attachés', 'location' => 'BKC Mumbai', 'commissioned' => '850+ Monogrammed Folios'],
                        ['initials' => 'IAS', 'name' => 'Indus Architecture Studio', 'sector' => 'Design & Urbanism Practice', 'location' => 'Ahmedabad · Delhi', 'commissioned' => 'Custom Plan & Tech Carry'],
                        ['initials' => 'SCL', 'name' => 'Sterling Chambers LLP', 'sector' => 'Senior Counsel Briefcases', 'location' => 'New Delhi · High Court', 'commissioned' => '310+ Tuscan Leather Cases'],
                        ['initials' => 'VGV', 'name' => 'Vanguard Global Ventures', 'sector' => 'Founder Summit Gifting', 'location' => 'Bengaluru · Singapore', 'commissioned' => '600+ 48H Weekenders'],
                        ['initials' => 'ZMC', 'name' => 'WestCoast MedTech Conclave', 'sector' => 'International Delegate Carry', 'location' => 'Gandhinagar GIFT City', 'commissioned' => '1,200+ Commuter Packs'],
                        ['initials' => 'RKP', 'name' => 'Royal Kathiawar Polo Club', 'sector' => 'Tournament & Patron Editions', 'location' => 'Rajkot · Jodhpur', 'commissioned' => 'Numbered Saddle Holdalls'],
                    ],
                    'stories' => [
                        ['quote' => 'We commissioned 180 blind-debossed cognac folios and cabin spinners for our annual partners retreat. Every single piece arrived in museum-grade packaging.', 'author' => ' Siddharth Parekh', 'role' => 'Senior Managing Director · Mumbai', 'piece' => 'Sabarmati Attaché Briefcase', 'rating' => 5],
                        ['quote' => '42 domestic and international flights in twelve months — the Hinomoto wheels and leather trim on my Voyager Spinner still feel effortlessly silent.', 'author' => 'Ananya Deshmukh', 'role' => 'Principal Architect · Ahmedabad', 'piece' => 'Voyager 55cm Cabin Spinner Pro', 'rating' => 5],
                        ['quote' => 'Rarely do you find an Indian heritage house whose brass hardware, edge paint, and hide selection stand shoulder-to-shoulder with Milanese ateliers.', 'author' => 'Kabir Malhotra', 'role' => 'Venture Partner · Bengaluru', 'piece' => 'Heritage 48-Hour Weekender', 'rating' => 5],
                    ],
                ],
            ],
            'customer_reviews' => [
                'label' => 'Verified Product Reviews',
                'group' => 'Social Proof',
                'variants' => ['masonry_3' => '3-Column Verified Feed', 'highlight_slider' => 'Highlighted Reviews'],
                'defaults' => ['eyebrow' => 'Verified Buyers', 'title' => 'Real Experiences From Our Community', 'limit' => 6],
            ],
            'faq_accordion' => [
                'label' => 'FAQ Accordion',
                'group' => 'Editorial & Content',
                'variants' => ['centered_narrow' => 'Centered Accordion', 'two_column' => 'Split Header + Accordion'],
                'defaults' => ['eyebrow' => 'Client Concierge', 'title' => 'Frequently Asked Questions', 'subtitle' => 'Everything you need to know about shipping, care, and warranty.'],
            ],
            'newsletter_signup' => [
                'label' => 'Newsletter Signup',
                'group' => 'Conversion',
                'variants' => ['luxury_box' => 'Framed Luxury Card', 'minimal_inline' => 'Minimal Inline Bar'],
                'defaults' => [
                    'eyebrow' => 'Private List',
                    'title' => 'Receive Early Access to Limited Drops',
                    'subtitle' => 'Join our private client list for archival releases, care guides, and members-only invitations.',
                    'button_text' => 'Join The List',
                ],
            ],
            'trust_badges' => [
                'label' => 'Trust & Craftsmanship Badges',
                'group' => 'Social Proof',
                'variants' => ['icon_row_4' => '4-Pillar Row', 'bordered_pillars' => 'Bordered Luxury Cards'],
                'defaults' => [
                    'items' => [
                        ['title' => '5-Year Structural Warranty', 'desc' => 'Comprehensive coverage on shells, zippers, wheels, and handles.'],
                        ['title' => 'Insured Express Dispatch', 'desc' => 'Tracked doorstep delivery in protective dust bags & rigid cartons.'],
                        ['title' => '100% Secure Checkout', 'desc' => '256-bit encrypted payments via UPI, Cards, Netbanking & COD.'],
                        ['title' => '7-Day Effortless Returns', 'desc' => 'Complimentary pickup & swift refunds on unused pieces.'],
                    ],
                ],
            ],
            'service_highlights' => [
                'label' => 'Concierge Service Highlights',
                'group' => 'Social Proof',
                'variants' => ['cards_4' => '4 Service Cards', 'minimal_strip' => 'Slim Concierge Strip'],
                'defaults' => [
                    'eyebrow' => 'At Your Service',
                    'title' => 'Signature Client Privileges',
                    'items' => [
                        ['title' => 'Bespoke Gift Wrapping', 'desc' => 'Presented in signature rigid boxes with handwritten note cards.'],
                        ['title' => 'Corporate & Bulk Gifting', 'desc' => 'Custom embossing & dedicated account concierge for enterprises.'],
                        ['title' => 'Lifetime Leather Care', 'desc' => 'Complimentary conditioning & hardware servicing at our store.'],
                        ['title' => 'Personal Styling Advice', 'desc' => 'Direct WhatsApp & phone consultation for travel sizing.'],
                    ],
                ],
            ],
            'instagram_gallery' => [
                'label' => 'Lookbook / Social Gallery',
                'group' => 'Social Proof',
                'variants' => ['mosaic_6' => '6-Tile Visual Strip', 'square_4' => '4-Column Lookbook'],
                'defaults' => [
                    'eyebrow' => 'In The Wild',
                    'title' => 'Spotted Around The Globe',
                    'handle' => '@atelier.journal',
                    'items' => [
                        ['caption' => 'Morning departure — Terminal 2', 'image_url' => '', 'link' => '/shop'],
                        ['caption' => 'Saddle leather executive carry', 'image_url' => '', 'link' => '/shop'],
                        ['caption' => 'Weekender in full-grain cognac', 'image_url' => '', 'link' => '/shop'],
                        ['caption' => 'Precision anodized lock detail', 'image_url' => '', 'link' => '/shop'],
                    ],
                ],
            ],
            'custom_content' => [
                'label' => 'Custom Rich Content / HTML',
                'group' => 'Editorial & Content',
                'variants' => ['contained' => 'Contained Frame', 'full_bleed' => 'Full Width'],
                'defaults' => [
                    'title' => 'Bespoke Craftsmanship Note',
                    'html' => '<div class="text-center max-w-2xl mx-auto"><p class="text-lg opacity-80">Crafted for discerning travellers seeking durability, poise, and understated distinction.</p></div>',
                ],
            ],
            'call_to_action' => [
                'label' => 'Call-To-Action Banner',
                'group' => 'Conversion',
                'variants' => ['centered_gold' => 'Centered Luxury CTA', 'split_concierge' => 'Split Concierge CTA'],
                'defaults' => [
                    'eyebrow' => 'Ready For Departure?',
                    'title' => 'Upgrade Every Mile You Travel',
                    'subtitle' => 'Explore our complete collection of luggage, briefcases, backpacks, and everyday carry.',
                    'cta_text' => 'Shop Complete Catalog',
                    'cta_url' => '/shop',
                    'secondary_cta_text' => 'Contact Concierge',
                    'secondary_cta_url' => '/contact',
                ],
            ],
        ];
    }

    public function defaultDesign(): array
    {
        return [
            'bg_color' => '',
            'text_color' => '',
            'padding_y' => 'py-16 lg:py-24',
            'container_width' => 'store-container',
            'text_align' => 'left',
            'animation' => 'fade-up',
            'visible_desktop' => true,
            'visible_tablet' => true,
            'visible_mobile' => true,
        ];
    }

    public function hydrateSectionData(PageSection $section, bool $useDraft = false): array
    {
        $resolved = $section->resolvedData($useDraft);
        $content = $resolved['content'] ?? [];
        $design = array_merge($this->defaultDesign(), $resolved['design'] ?? []);
        $variant = $resolved['layout_variant'] ?? $section->layout_variant;
        $limit = max(1, min(16, (int) ($content['limit'] ?? 4)));
        $extra = [];

        switch ($section->section_type) {
            case 'featured_products':
                $items = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images'])->where('products.is_featured', true)->orderBy('products.sort_order')->orderByDesc('products.sales_count')->latest('products.created_at')->limit($limit)->get();
                if ($items->isEmpty()) {
                    $items = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images'])->orderBy('products.sort_order')->latest('products.created_at')->limit($limit)->get();
                }
                $extra['products'] = $items;
                break;

            case 'trending_products':
                $extra['products'] = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images'])
                    ->orderByDesc('products.is_trending')->orderBy('products.sort_order')->orderByDesc('products.views_count')->limit($limit)->get();
                break;

            case 'new_arrivals':
                $extra['products'] = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images'])
                    ->orderByDesc('products.is_new')->orderBy('products.sort_order')->latest('products.created_at')->limit($limit)->get();
                break;

            case 'best_sellers':
                $extra['products'] = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images'])
                    ->orderByDesc('products.sales_count')->orderBy('products.sort_order')->latest('products.created_at')->limit($limit)->get();
                break;

            case 'product_carousel':
            case 'product_grid':
                $q = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'images']);
                if (! empty($content['category_id'])) {
                    $q->where('products.primary_category_id', (int) $content['category_id']);
                }
                $extra['products'] = $q->orderBy('products.sort_order')->orderByDesc('products.sales_count')->latest('products.created_at')->limit($limit)->get();
                break;

            case 'category_showcase':
                $extra['categories'] = Category::where('is_visible', true)->orderByDesc('is_featured')->orderBy('sort_order')->limit($limit)->get();
                break;

            case 'collection_grid':
                $extra['collections'] = Collection::where('is_visible', true)->orderByDesc('is_featured')->orderBy('sort_order')->limit($limit)->get();
                break;

            case 'brand_showcase':
                $extra['brands'] = Brand::visible()->orderBy('sort_order')->limit(8)->get();
                break;

            case 'customer_reviews':
            case 'testimonials':
                $extra['reviews'] = ProductReview::with('product')->where('status', 'approved')->orderByDesc('rating')->latest()->limit($limit)->get();
                break;

            case 'faq_accordion':
                $extra['faqs'] = Faq::where('is_active', true)->orderBy('sort_order')->limit(8)->get();
                break;

            case 'countdown_offer':
                $extra['flashSale'] = FlashSale::where('is_active', true)->where('ends_at', '>', now())->first();
                break;
        }

        return [
            'section' => $section,
            'variant' => $variant,
            'content' => $content,
            'style' => $design,
            'extra' => $extra,
        ];
    }

    public function publishPage(string $pageKey, ?int $userId = null, string $label = 'Published layout'): BuilderRevision
    {
        return DB::transaction(function () use ($pageKey, $userId, $label) {
            $sections = PageSection::where('page_key', $pageKey)->orderBy('sort_order')->get();

            foreach ($sections as $sec) {
                $snapshot = [
                    'layout_variant' => $sec->layout_variant,
                    'content' => $sec->content ?? [],
                    'design' => $sec->design ?? $this->defaultDesign(),
                ];
                $sec->update([
                    'status' => 'published',
                    'published_snapshot' => $snapshot,
                ]);
            }

            $revisionData = $sections->fresh()->map(fn (PageSection $s) => [
                'section_type' => $s->section_type,
                'layout_variant' => $s->layout_variant,
                'title' => $s->title,
                'sort_order' => $s->sort_order,
                'is_enabled' => $s->is_enabled,
                'content' => $s->content,
                'design' => $s->design,
            ])->values()->all();

            return BuilderRevision::create([
                'page_key' => $pageKey,
                'label' => $label,
                'sections_snapshot' => $revisionData,
                'created_by' => $userId,
                'created_at' => now(),
            ]);
        });
    }

    public function rollbackToRevision(BuilderRevision $revision, ?int $userId = null): void
    {
        DB::transaction(function () use ($revision, $userId) {
            PageSection::where('page_key', $revision->page_key)->delete();

            foreach ($revision->sections_snapshot as $idx => $row) {
                $design = $row['design'] ?? $this->defaultDesign();
                $content = $row['content'] ?? [];
                $variant = $row['layout_variant'] ?? 'default';

                PageSection::create([
                    'page_key' => $revision->page_key,
                    'section_type' => $row['section_type'],
                    'layout_variant' => $variant,
                    'title' => $row['title'] ?? $row['section_type'],
                    'sort_order' => $row['sort_order'] ?? $idx,
                    'is_enabled' => $row['is_enabled'] ?? true,
                    'status' => 'published',
                    'content' => $content,
                    'design' => $design,
                    'published_snapshot' => [
                        'layout_variant' => $variant,
                        'content' => $content,
                        'design' => $design,
                    ],
                ]);
            }

            $this->publishPage($revision->page_key, $userId, "Rolled back to revision #{$revision->id}");
        });
    }

    public function saveAsTemplate(string $pageKey, string $name, ?int $userId = null): SectionTemplate
    {
        $sections = PageSection::where('page_key', $pageKey)->orderBy('sort_order')->get();
        $snapshot = $sections->map(fn (PageSection $s) => [
            'section_type' => $s->section_type,
            'layout_variant' => $s->layout_variant,
            'title' => $s->title,
            'is_enabled' => $s->is_enabled,
            'content' => $s->content,
            'design' => $s->design,
        ])->values()->all();

        return SectionTemplate::create([
            'name' => $name,
            'section_type' => 'page_layout',
            'layout_variant' => $pageKey,
            'content' => ['sections' => $snapshot],
            'design' => [],
            'created_by' => $userId,
        ]);
    }

    public function seedDefaultHomeLayout(): void
    {
        if (PageSection::where('page_key', 'home')->exists()) {
            return;
        }

        $catalog = $this->sectionCatalog();
        $starter = [
            ['type' => 'hero_fullscreen', 'variant' => 'left_editorial'],
            ['type' => 'trust_badges', 'variant' => 'icon_row_4'],
            ['type' => 'poster_carousel', 'variant' => 'cinema_rail'],
            ['type' => 'category_showcase', 'variant' => 'portrait_4'],
            ['type' => 'featured_products', 'variant' => 'grid_4'],
            ['type' => 'awards_recognition', 'variant' => 'laurel_grid'],
            ['type' => 'new_arrivals', 'variant' => 'grid_4'],
            ['type' => 'countdown_offer', 'variant' => 'dark_luxury'],
            ['type' => 'our_clients', 'variant' => 'marquee_and_stories'],
            ['type' => 'faq_accordion', 'variant' => 'two_column'],
            ['type' => 'newsletter_signup', 'variant' => 'luxury_box'],
        ];

        foreach ($starter as $idx => $item) {
            $def = $catalog[$item['type']];
            $design = $this->defaultDesign();
            PageSection::create([
                'page_key' => 'home',
                'section_type' => $item['type'],
                'layout_variant' => $item['variant'],
                'title' => $def['label'],
                'sort_order' => $idx,
                'is_enabled' => true,
                'status' => 'published',
                'content' => $def['defaults'],
                'design' => $design,
                'published_snapshot' => [
                    'layout_variant' => $item['variant'],
                    'content' => $def['defaults'],
                    'design' => $design,
                ],
            ]);
        }
    }
}
