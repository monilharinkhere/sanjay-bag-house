<?php

namespace App\Services;

use App\Models\ThemePreset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ThemeService
{
    private const CACHE_KEY = 'platform.theme.active';

    private ?array $resolvedCache = null;

    public static function builtInPresets(): array
    {
        return [
            [
                'name' => 'Modern Luxury',
                'slug' => 'modern-luxury',
                'description' => 'Kinetic Typography Commerce — bold oversized grotesque headlines, Swiss architectural hairlines, dark heritage olive contrast, and floating studio cutouts.',
                'is_active' => true,
                'tokens' => [
                    'primary_color' => '#141F17',
                    'secondary_color' => '#283C2C',
                    'accent_color' => '#9E7B42',
                    'background_color' => '#F2F1EC',
                    'surface_color' => '#FFFFFF',
                    'surface_alt_color' => '#E7E9E2',
                    'text_color' => '#111813',
                    'text_muted_color' => '#545E56',
                    'border_color' => '#D2D7CD',
                    'dark_background_color' => '#0D130F',
                    'dark_surface_color' => '#151F18',
                    'dark_text_color' => '#F2F4F0',
                    'dark_border_color' => '#263429',
                    'appearance_mode' => 'light',
                    'heading_font' => "'Syne', 'Space Grotesk', system-ui, sans-serif",
                    'body_font' => "'Space Grotesk', 'Plus Jakarta Sans', system-ui, sans-serif",
                    'base_font_size' => '16px',
                    'button_style' => 'pill',
                    'border_radius' => '16px',
                    'shadow_intensity' => 'elevated',
                    'container_width' => '1440px',
                    'product_card_style' => 'elevated',
                    'header_style' => 'centered-luxury',
                    'sticky_header' => true,
                    'footer_style' => 'editorial-dark',
                    'nav_style' => 'uppercase-tracked',
                    'animation_intensity' => 'cinematic',
                    'section_spacing' => 'spacious',
                ],
            ],
            [
                'name' => 'Futuristic Commerce',
                'slug' => 'futuristic-commerce',
                'description' => 'Obsidian noir interface with precision titanium surfaces, cobalt energy accents, and sleek geometric display type.',
                'is_active' => false,
                'tokens' => [
                    'primary_color' => '#3B82F6',
                    'secondary_color' => '#1E293B',
                    'accent_color' => '#06B6D4',
                    'background_color' => '#090B10',
                    'surface_color' => '#111520',
                    'surface_alt_color' => '#171C2B',
                    'text_color' => '#F3F6FC',
                    'text_muted_color' => '#94A3B8',
                    'border_color' => '#232B3E',
                    'dark_background_color' => '#090B10',
                    'dark_surface_color' => '#111520',
                    'dark_text_color' => '#F3F6FC',
                    'dark_border_color' => '#232B3E',
                    'appearance_mode' => 'dark',
                    'heading_font' => "'Space Grotesk', system-ui, sans-serif",
                    'body_font' => "'Inter', system-ui, sans-serif",
                    'base_font_size' => '15px',
                    'button_style' => 'pill',
                    'border_radius' => '12px',
                    'shadow_intensity' => 'elevated',
                    'container_width' => '1440px',
                    'product_card_style' => 'framed',
                    'header_style' => 'minimal-left',
                    'sticky_header' => true,
                    'footer_style' => 'atelier-4col',
                    'nav_style' => 'clean-modern',
                    'animation_intensity' => 'cinematic',
                    'section_spacing' => 'balanced',
                ],
            ],
            [
                'name' => 'Minimalist Premium',
                'slug' => 'minimalist-premium',
                'description' => 'Pure gallery white space, razor-sharp zero-radius framing, carbon typography, and quiet museum-grade restraint.',
                'is_active' => false,
                'tokens' => [
                    'primary_color' => '#121212',
                    'secondary_color' => '#3F3F46',
                    'accent_color' => '#52525B',
                    'background_color' => '#FFFFFF',
                    'surface_color' => '#FAFAFA',
                    'surface_alt_color' => '#F4F4F5',
                    'text_color' => '#111111',
                    'text_muted_color' => '#71717A',
                    'border_color' => '#E4E4E7',
                    'dark_background_color' => '#0A0A0A',
                    'dark_surface_color' => '#141414',
                    'dark_text_color' => '#FAFAFA',
                    'dark_border_color' => '#27272A',
                    'appearance_mode' => 'light',
                    'heading_font' => "'Inter', system-ui, sans-serif",
                    'body_font' => "'Inter', system-ui, sans-serif",
                    'base_font_size' => '15px',
                    'button_style' => 'sharp',
                    'border_radius' => '0px',
                    'shadow_intensity' => 'none',
                    'container_width' => '1400px',
                    'product_card_style' => 'minimal',
                    'header_style' => 'minimal-left',
                    'sticky_header' => true,
                    'footer_style' => 'minimal-2col',
                    'nav_style' => 'uppercase-tracked',
                    'animation_intensity' => 'subtle',
                    'section_spacing' => 'spacious',
                ],
            ],
            [
                'name' => 'Bold Editorial',
                'slug' => 'bold-editorial',
                'description' => 'Warm parchment backdrop paired with rich espresso ink, vermilion editorial accents, and high-contrast serif headlines.',
                'is_active' => false,
                'tokens' => [
                    'primary_color' => '#1C120C',
                    'secondary_color' => '#432818',
                    'accent_color' => '#C2410C',
                    'background_color' => '#F5EFE6',
                    'surface_color' => '#FCF9F4',
                    'surface_alt_color' => '#EBE1D3',
                    'text_color' => '#1C120C',
                    'text_muted_color' => '#6C584C',
                    'border_color' => '#D6C7B2',
                    'dark_background_color' => '#140E0A',
                    'dark_surface_color' => '#1F1610',
                    'dark_text_color' => '#F5EFE6',
                    'dark_border_color' => '#36271E',
                    'appearance_mode' => 'light',
                    'heading_font' => "'Playfair Display', Georgia, serif",
                    'body_font' => "'Plus Jakarta Sans', system-ui, sans-serif",
                    'base_font_size' => '16px',
                    'button_style' => 'solid',
                    'border_radius' => '4px',
                    'shadow_intensity' => 'subtle',
                    'container_width' => '1440px',
                    'product_card_style' => 'framed',
                    'header_style' => 'editorial-split',
                    'sticky_header' => true,
                    'footer_style' => 'editorial-dark',
                    'nav_style' => 'uppercase-tracked',
                    'animation_intensity' => 'cinematic',
                    'section_spacing' => 'spacious',
                ],
            ],
            [
                'name' => 'Elegant Classic',
                'slug' => 'elegant-classic',
                'description' => 'Heritage cream linen, deep midnight navy, antique brass accents, and timeless literary typography.',
                'is_active' => false,
                'tokens' => [
                    'primary_color' => '#0F172A',
                    'secondary_color' => '#1E293B',
                    'accent_color' => '#A16207',
                    'background_color' => '#FCFBF7',
                    'surface_color' => '#FFFFFF',
                    'surface_alt_color' => '#F3EFE6',
                    'text_color' => '#0F172A',
                    'text_muted_color' => '#475569',
                    'border_color' => '#E2DDD2',
                    'dark_background_color' => '#0B1120',
                    'dark_surface_color' => '#131C31',
                    'dark_text_color' => '#F8FAFC',
                    'dark_border_color' => '#1E293B',
                    'appearance_mode' => 'light',
                    'heading_font' => "'Cormorant Garamond', Georgia, serif",
                    'body_font' => "'Plus Jakarta Sans', system-ui, sans-serif",
                    'base_font_size' => '16px',
                    'button_style' => 'outline-luxury',
                    'border_radius' => '4px',
                    'shadow_intensity' => 'subtle',
                    'container_width' => '1320px',
                    'product_card_style' => 'editorial',
                    'header_style' => 'centered-luxury',
                    'sticky_header' => true,
                    'footer_style' => 'atelier-4col',
                    'nav_style' => 'serif-classic',
                    'animation_intensity' => 'subtle',
                    'section_spacing' => 'balanced',
                ],
            ],
            [
                'name' => 'Contemporary Retail',
                'slug' => 'contemporary-retail',
                'description' => 'Crisp pearl surfaces, deep forest pine accents, approachable rounded geometry, and conversion-focused clarity.',
                'is_active' => false,
                'tokens' => [
                    'primary_color' => '#0F766E',
                    'secondary_color' => '#0F172A',
                    'accent_color' => '#D97706',
                    'background_color' => '#F8FAFC',
                    'surface_color' => '#FFFFFF',
                    'surface_alt_color' => '#F1F5F9',
                    'text_color' => '#0F172A',
                    'text_muted_color' => '#64748B',
                    'border_color' => '#E2E8F0',
                    'dark_background_color' => '#0F172A',
                    'dark_surface_color' => '#1E293B',
                    'dark_text_color' => '#F8FAFC',
                    'dark_border_color' => '#334155',
                    'appearance_mode' => 'light',
                    'heading_font' => "'Plus Jakarta Sans', system-ui, sans-serif",
                    'body_font' => "'Plus Jakarta Sans', system-ui, sans-serif",
                    'base_font_size' => '16px',
                    'button_style' => 'solid',
                    'border_radius' => '10px',
                    'shadow_intensity' => 'medium',
                    'container_width' => '1380px',
                    'product_card_style' => 'elevated',
                    'header_style' => 'minimal-left',
                    'sticky_header' => true,
                    'footer_style' => 'atelier-4col',
                    'nav_style' => 'clean-modern',
                    'animation_intensity' => 'subtle',
                    'section_spacing' => 'balanced',
                ],
            ],
        ];
    }

    public function seedPresets(): void
    {
        $hasActive = ThemePreset::query()->where('is_active', true)->exists();

        foreach (self::builtInPresets() as $preset) {
            ThemePreset::updateOrCreate(
                ['slug' => $preset['slug']],
                [
                    'name' => $preset['name'],
                    'description' => $preset['description'],
                    'is_system' => true,
                    'is_active' => $hasActive ? ThemePreset::where('slug', $preset['slug'])->value('is_active') ?? false : $preset['is_active'],
                    'tokens' => $preset['tokens'],
                ]
            );
        }

        if (! ThemePreset::query()->where('is_active', true)->exists()) {
            ThemePreset::query()->where('slug', 'modern-luxury')->update(['is_active' => true]);
        }

        $this->flush();
    }

    public function active(): array
    {
        if ($this->resolvedCache !== null) {
            return $this->resolvedCache;
        }

        $fallback = self::builtInPresets()[0];

        try {
            if (! Schema::hasTable('theme_presets')) {
                return $this->resolvedCache = $fallback;
            }

            $data = Cache::remember(self::CACHE_KEY, 3600, function () use ($fallback) {
                $preset = ThemePreset::query()->where('is_active', true)->first()
                    ?? ThemePreset::query()->first();

                if (! $preset) {
                    return $fallback;
                }

                return [
                    'id' => $preset->id,
                    'name' => $preset->name,
                    'slug' => $preset->slug,
                    'description' => $preset->description,
                    'tokens' => array_replace($fallback['tokens'], $preset->tokens ?? []),
                    'custom_css' => $preset->custom_css,
                ];
            });

            return $this->resolvedCache = $data;
        } catch (\Throwable) {
            return $this->resolvedCache = $fallback;
        }
    }

    public function cssVariables(?array $overrideTokens = null): string
    {
        $active = $this->active();
        $t = array_replace($active['tokens'], $overrideTokens ?? []);

        $sectionPy = match ($t['section_spacing'] ?? 'spacious') {
            'compact' => '3.25rem',
            'balanced' => '4.75rem',
            default => '6.25rem',
        };

        $shadow = match ($t['shadow_intensity'] ?? 'subtle') {
            'none' => 'none',
            'medium' => '0 10px 30px -10px rgba(0,0,0,0.08)',
            'elevated' => '0 20px 45px -15px rgba(0,0,0,0.16)',
            default => '0 4px 20px -4px rgba(0,0,0,0.05)',
        };

        $btnRadius = match ($t['button_style'] ?? 'sharp') {
            'pill' => '9999px',
            'sharp' => '2px',
            default => $t['border_radius'] ?? '4px',
        };

        $vars = [
            '--color-primary' => $t['primary_color'],
            '--color-secondary' => $t['secondary_color'],
            '--color-accent' => $t['accent_color'],
            '--color-bg' => $t['background_color'],
            '--color-surface' => $t['surface_color'],
            '--color-surface-alt' => $t['surface_alt_color'],
            '--color-text' => $t['text_color'],
            '--color-text-muted' => $t['text_muted_color'],
            '--color-border' => $t['border_color'],
            '--font-heading' => $t['heading_font'],
            '--font-body' => $t['body_font'],
            '--font-size-base' => $t['base_font_size'],
            '--radius-base' => $t['border_radius'],
            '--radius-btn' => $btnRadius,
            '--shadow-card' => $shadow,
            '--container-max' => $t['container_width'],
            '--section-py' => $sectionPy,
        ];

        $darkVars = [
            '--color-bg' => $t['dark_background_color'] ?? '#0E0D0C',
            '--color-surface' => $t['dark_surface_color'] ?? '#171614',
            '--color-surface-alt' => '#201E1B',
            '--color-text' => $t['dark_text_color'] ?? '#F5F2EC',
            '--color-text-muted' => '#A8A29E',
            '--color-border' => $t['dark_border_color'] ?? '#2A2723',
        ];

        $rootRule = ':root { '.collect($vars)->map(fn ($v, $k) => "{$k}: {$v};")->implode(' ').' }';
        $darkRule = 'html.store-dark { '.collect($darkVars)->map(fn ($v, $k) => "{$k}: {$v};")->implode(' ').' }';
        $custom = trim((string) ($active['custom_css'] ?? ''));

        return $rootRule."\n".$darkRule.($custom !== '' ? "\n".$custom : '');
    }

    public function defaultTokens(): array
    {
        return self::builtInPresets()[0]['tokens'];
    }

    public function activate(ThemePreset $preset): void
    {
        ThemePreset::query()->where('id', '!=', $preset->id)->update(['is_active' => false]);
        $preset->update(['is_active' => true]);
        $this->flush();
    }

    public function flush(): void
    {
        $this->resolvedCache = null;
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
        }
    }
}
