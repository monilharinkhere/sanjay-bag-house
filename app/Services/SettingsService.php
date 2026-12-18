<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    private const CACHE_KEY = 'platform.settings.all';

    private ?array $runtimeCache = null;

    public static function defaults(): array
    {
        return [
            // General & Branding
            'store_name' => ['group' => 'general', 'value' => 'Sanjay Bag House', 'type' => 'string', 'is_public' => true],
            'store_tagline' => ['group' => 'general', 'value' => 'Architectural Leather Goods & Fine Travel Carry', 'type' => 'string', 'is_public' => true],
            'store_description' => ['group' => 'general', 'value' => 'Handcrafted full-grain leather bags, modular travel luggage, and executive briefcases designed for discerning modern travellers.', 'type' => 'text', 'is_public' => true],
            'logo_path' => ['group' => 'branding', 'value' => '/images/brand/nsb6-horizontal.png', 'type' => 'string', 'is_public' => true],
            'logo_dark_path' => ['group' => 'branding', 'value' => '/images/brand/nsb6-stacked.png', 'type' => 'string', 'is_public' => true],
            'favicon_path' => ['group' => 'branding', 'value' => '/images/brand/nsb6-favicon.png', 'type' => 'string', 'is_public' => true],
            'announcement_enabled' => ['group' => 'branding', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
            'announcement_text' => ['group' => 'branding', 'value' => 'Complimentary Express Insured Delivery Across India on Orders Above ₹4,999 · Code ATELIER10 for 10% Off First Order', 'type' => 'string', 'is_public' => true],
            'announcement_url' => ['group' => 'branding', 'value' => '/shop', 'type' => 'string', 'is_public' => true],

            // Contact & Business Address
            'store_email' => ['group' => 'contact', 'value' => 'concierge@sanjaybaghouse.com', 'type' => 'string', 'is_public' => true],
            'support_phone' => ['group' => 'contact', 'value' => '+91 79 4008 9200', 'type' => 'string', 'is_public' => true],
            'whatsapp_number' => ['group' => 'contact', 'value' => '+919825009200', 'type' => 'string', 'is_public' => true],
            'business_legal_name' => ['group' => 'contact', 'value' => 'Sanjay Bag House Pvt. Ltd.', 'type' => 'string', 'is_public' => true],
            'business_address_line1' => ['group' => 'contact', 'value' => '402 Heritage Arcade, CG Road, Navrangpura', 'type' => 'string', 'is_public' => true],
            'business_city' => ['group' => 'contact', 'value' => 'Ahmedabad', 'type' => 'string', 'is_public' => true],
            'business_state' => ['group' => 'contact', 'value' => 'Gujarat', 'type' => 'string', 'is_public' => true],
            'business_postal_code' => ['group' => 'contact', 'value' => '380009', 'type' => 'string', 'is_public' => true],
            'business_country' => ['group' => 'contact', 'value' => 'IN', 'type' => 'string', 'is_public' => true],
            'store_hours' => ['group' => 'contact', 'value' => 'Mon – Sat: 10:30 AM – 8:30 PM IST', 'type' => 'string', 'is_public' => true],

            // Currency, Locale & Timezone
            'currency_code' => ['group' => 'currency', 'value' => 'INR', 'type' => 'string', 'is_public' => true],
            'currency_symbol' => ['group' => 'currency', 'value' => '₹', 'type' => 'string', 'is_public' => true],
            'currency_position' => ['group' => 'currency', 'value' => 'before', 'type' => 'string', 'is_public' => true],
            'timezone' => ['group' => 'currency', 'value' => 'Asia/Kolkata', 'type' => 'string', 'is_public' => false],
            'default_language' => ['group' => 'currency', 'value' => 'en', 'type' => 'string', 'is_public' => true],

            // Tax & GST Configuration
            'tax_enabled' => ['group' => 'tax', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
            'prices_include_tax' => ['group' => 'tax', 'value' => '0', 'type' => 'boolean', 'is_public' => true],
            'default_tax_rate' => ['group' => 'tax', 'value' => '18', 'type' => 'float', 'is_public' => true],
            'reduced_tax_rate' => ['group' => 'tax', 'value' => '12', 'type' => 'float', 'is_public' => true],
            'gst_enabled' => ['group' => 'tax', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
            'business_gstin' => ['group' => 'tax', 'value' => '24AABCS9200R1Z5', 'type' => 'string', 'is_public' => true],
            'business_origin_state' => ['group' => 'tax', 'value' => 'Gujarat', 'type' => 'string', 'is_public' => true],

            // Invoice Branding & Numbering
            'invoice_prefix' => ['group' => 'invoice', 'value' => 'INV-2026-', 'type' => 'string', 'is_public' => false],
            'order_prefix' => ['group' => 'invoice', 'value' => 'SBH-', 'type' => 'string', 'is_public' => false],
            'invoice_footer_note' => ['group' => 'invoice', 'value' => 'Thank you for choosing handcrafted excellence. Every piece carries our 5-Year Craftsmanship Warranty.', 'type' => 'text', 'is_public' => false],

            // Checkout & Customer Settings
            'guest_checkout_enabled' => ['group' => 'checkout', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
            'customer_registration_enabled' => ['group' => 'customer', 'value' => '1', 'type' => 'boolean', 'is_public' => true],
            'free_shipping_threshold' => ['group' => 'checkout', 'value' => '4999', 'type' => 'float', 'is_public' => true],
            'min_order_amount' => ['group' => 'checkout', 'value' => '0', 'type' => 'float', 'is_public' => true],
            'low_stock_global_threshold' => ['group' => 'checkout', 'value' => '5', 'type' => 'integer', 'is_public' => false],

            // Social Media
            'social_instagram' => ['group' => 'social', 'value' => 'https://instagram.com/sanjaybaghouse', 'type' => 'string', 'is_public' => true],
            'social_facebook' => ['group' => 'social', 'value' => 'https://facebook.com/sanjaybaghouse', 'type' => 'string', 'is_public' => true],
            'social_pinterest' => ['group' => 'social', 'value' => 'https://pinterest.com/sanjaybaghouse', 'type' => 'string', 'is_public' => true],
            'social_youtube' => ['group' => 'social', 'value' => 'https://youtube.com/@sanjaybaghouse', 'type' => 'string', 'is_public' => true],
            'social_x' => ['group' => 'social', 'value' => '', 'type' => 'string', 'is_public' => true],

            // Footer & Copyright
            'footer_about' => ['group' => 'footer', 'value' => 'Crafted in small batches from vegetable-tanned full-grain hides and aerospace-grade polycarbonate shells.', 'type' => 'text', 'is_public' => true],
            'footer_copyright' => ['group' => 'footer', 'value' => '© 2026 Sanjay Bag House. All rights reserved.', 'type' => 'string', 'is_public' => true],

            // Dynamic Footer Developer Credit (Admin → Website Settings → Footer Settings → Developer Credit)
            ...self::developerCreditDefaults(),

            // SEO & Analytics
            'seo_default_title' => ['group' => 'seo', 'value' => 'Sanjay Bag House — Handcrafted Luxury Bags, Luggage & Fine Leather Carry', 'type' => 'string', 'is_public' => true],
            'seo_default_description' => ['group' => 'seo', 'value' => 'Discover architectural leather totes, cabin luggage, executive briefcases, and handcrafted travel accessories.', 'type' => 'text', 'is_public' => true],
            'seo_og_image' => ['group' => 'seo', 'value' => '/images/brand/nsb6-og.png', 'type' => 'string', 'is_public' => true],
            'robots_txt' => ['group' => 'seo', 'value' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /checkout\nDisallow: /cart\nSitemap: /sitemap.xml", 'type' => 'text', 'is_public' => true],
            'google_analytics_id' => ['group' => 'analytics', 'value' => '', 'type' => 'string', 'is_public' => true],
            'google_search_console_verification' => ['group' => 'analytics', 'value' => '', 'type' => 'string', 'is_public' => true],

            // SMTP Settings
            'smtp_enabled' => ['group' => 'smtp', 'value' => '0', 'type' => 'boolean', 'is_public' => false],
            'smtp_host' => ['group' => 'smtp', 'value' => 'smtp.hostinger.com', 'type' => 'string', 'is_public' => false],
            'smtp_port' => ['group' => 'smtp', 'value' => '587', 'type' => 'integer', 'is_public' => false],
            'smtp_encryption' => ['group' => 'smtp', 'value' => 'tls', 'type' => 'string', 'is_public' => false],
            'smtp_username' => ['group' => 'smtp', 'value' => '', 'type' => 'string', 'is_public' => false],
            'smtp_password' => ['group' => 'smtp', 'value' => '', 'type' => 'string', 'is_public' => false],
            'mail_from_address' => ['group' => 'smtp', 'value' => 'concierge@sanjaybaghouse.com', 'type' => 'string', 'is_public' => false],
            'mail_from_name' => ['group' => 'smtp', 'value' => 'Sanjay Bag House', 'type' => 'string', 'is_public' => false],

            // Maintenance & Backups
            'maintenance_mode' => ['group' => 'maintenance', 'value' => '0', 'type' => 'boolean', 'is_public' => true],
            'maintenance_message' => ['group' => 'maintenance', 'value' => 'Our digital atelier is preparing a new seasonal collection. We will return shortly.', 'type' => 'text', 'is_public' => true],
            'backup_retention_count' => ['group' => 'maintenance', 'value' => '10', 'type' => 'integer', 'is_public' => false],
        ];
    }

    public function all(): array
    {
        if ($this->runtimeCache !== null) {
            return $this->runtimeCache;
        }

        $defaults = collect(self::defaults())->mapWithKeys(fn ($meta, $key) => [
            $key => $this->castRaw($meta['value'], $meta['type']),
        ])->all();

        try {
            if (! Schema::hasTable('settings')) {
                return $this->runtimeCache = $defaults;
            }

            $stored = Cache::remember(self::CACHE_KEY, 3600, function () {
                return Setting::query()->get()->mapWithKeys(fn (Setting $s) => [
                    $s->key => $s->typedValue(),
                ])->all();
            });

            return $this->runtimeCache = array_replace($defaults, $stored);
        } catch (\Throwable) {
            return $this->runtimeCache = $defaults;
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public function set(string $key, mixed $value, ?string $group = null, ?string $type = null, ?bool $isPublic = null): Setting
    {
        $meta = self::defaults()[$key] ?? [];
        $resolvedType = $type ?? ($meta['type'] ?? (is_bool($value) ? 'boolean' : (is_array($value) ? 'json' : 'string')));
        $resolvedGroup = $group ?? ($meta['group'] ?? 'general');
        $resolvedPublic = $isPublic ?? ($meta['is_public'] ?? false);

        $serialized = match ($resolvedType) {
            'boolean' => $value ? '1' : '0',
            'json' => is_string($value) ? $value : json_encode($value),
            default => (string) ($value ?? ''),
        };

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'group' => $resolvedGroup,
                'value' => $serialized,
                'type' => $resolvedType,
                'is_public' => $resolvedPublic,
            ]
        );

        $this->flush();

        return $setting;
    }

    public function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            $this->set($key, $value);
        }
        $this->flush();
    }

    public function updateMany(array $pairs, ?int $userId = null): void
    {
        $this->setMany($pairs);
    }

    public function seedDefaults(array $overrides = []): void
    {
        foreach (self::defaults() as $key => $meta) {
            $val = array_key_exists($key, $overrides) ? $overrides[$key] : $meta['value'];
            Setting::firstOrCreate(
                ['key' => $key],
                [
                    'group' => $meta['group'],
                    'value' => is_bool($val) ? ($val ? '1' : '0') : (string) $val,
                    'type' => $meta['type'],
                    'is_public' => $meta['is_public'],
                ]
            );
            if (array_key_exists($key, $overrides)) {
                $this->set($key, $overrides[$key], $meta['group'], $meta['type'], $meta['is_public']);
            }
        }
        $this->flush();
    }

    public static function developerCreditDefaults(): array
    {
        return [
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
    }

    public function resetDeveloperCredit(): void
    {
        foreach (self::developerCreditDefaults() as $key => $meta) {
            $this->set($key, $this->castRaw($meta['value'], $meta['type']), $meta['group'], $meta['type'], $meta['is_public']);
        }
        $this->flush();
    }

    public function developerCreditConfig(?bool $isHomePage = null): array
    {
        $all = $this->all();
        $enabled = (bool) ($all['developer_credit_enabled'] ?? false);
        $visibility = in_array(($all['developer_credit_visibility'] ?? 'all_pages'), ['all_pages', 'homepage_only'], true)
            ? $all['developer_credit_visibility']
            : 'all_pages';

        $onHome = $isHomePage ?? (function_exists('request') && request()?->routeIs('home'));

        $prefix = trim(strip_tags((string) ($all['developer_credit_prefix'] ?? '')));
        $name = trim(strip_tags((string) ($all['developer_credit_name'] ?? '')));
        $customNote = trim(strip_tags((string) ($all['developer_credit_custom_note'] ?? '')));
        $year = trim(strip_tags((string) ($all['developer_credit_year'] ?? '')));
        $logoPath = trim((string) ($all['developer_credit_logo_path'] ?? ''));

        $rawUrl = trim((string) ($all['developer_credit_url'] ?? ''));
        $safeUrl = '';
        if ($rawUrl !== '' && preg_match('/^https?:\/\/[^\s<>"\']+$/i', $rawUrl) && filter_var($rawUrl, FILTER_VALIDATE_URL)) {
            $safeUrl = $rawUrl;
        }

        $textColor = trim((string) ($all['developer_credit_text_color'] ?? ''));
        if (! preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $textColor)) {
            $textColor = '';
        }

        $hoverColor = trim((string) ($all['developer_credit_hover_color'] ?? ''));
        if (! preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $hoverColor)) {
            $hoverColor = '';
        }

        $alignment = in_array(($all['developer_credit_alignment'] ?? 'split'), ['left', 'center', 'right', 'split'], true)
            ? $all['developer_credit_alignment']
            : 'split';

        $openNewTab = (bool) ($all['developer_credit_open_new_tab'] ?? true);
        $nofollow = (bool) ($all['developer_credit_rel_nofollow'] ?? false);
        $rels = array_filter([
            $openNewTab ? 'noopener' : null,
            $openNewTab ? 'noreferrer' : null,
            $nofollow ? 'nofollow' : null,
        ]);

        $hasVisibleContent = ($name !== '' || $customNote !== '' || $logoPath !== '');
        $visibilityAllowed = ($visibility === 'all_pages') || ($visibility === 'homepage_only' && $onHome);

        return [
            'should_render' => $enabled && $hasVisibleContent && $visibilityAllowed,
            'enabled' => $enabled,
            'prefix' => $prefix,
            'name' => $name,
            'url' => $safeUrl,
            'open_new_tab' => $openNewTab,
            'rel' => implode(' ', $rels),
            'show_heart' => (bool) ($all['developer_credit_show_heart'] ?? false),
            'custom_note' => $customNote,
            'year' => $year,
            'alignment' => $alignment,
            'text_color' => $textColor,
            'hover_color' => $hoverColor,
            'logo_path' => $logoPath,
            'visibility' => $visibility,
        ];
    }

    public function flush(): void
    {
        $this->runtimeCache = null;
        try {
            Cache::forget(self::CACHE_KEY);
            Cache::forget('storefront.layout.chrome');
        } catch (\Throwable) {
        }
    }

    public function formatMoney(float|int|string|null $amount): string
    {
        $num = (float) ($amount ?? 0);
        $symbol = (string) $this->get('currency_symbol', '₹');
        $position = (string) $this->get('currency_position', 'before');
        $formatted = number_format($num, fmod($num, 1.0) == 0.0 ? 0 : 2);

        return $position === 'after' ? "{$formatted} {$symbol}" : "{$symbol}{$formatted}";
    }

    private function castRaw(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $value,
            'float' => (float) $value,
            'json' => is_array($value) ? $value : (json_decode((string) $value, true) ?? []),
            default => $value,
        };
    }
}
