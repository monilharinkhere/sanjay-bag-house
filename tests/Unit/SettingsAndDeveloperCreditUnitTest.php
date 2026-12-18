<?php

namespace Tests\Unit;

use App\Services\MediaService;
use App\Services\SettingsService;
use App\Support\InstallerState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsAndDeveloperCreditUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_developer_credit_sanitizes_xss_urls_colors_and_auto_hides_when_empty_or_disabled(): void
    {
        $settings = app(SettingsService::class);

        // Default configuration renders cleanly
        $defaultConfig = $settings->developerCreditConfig(true);
        $this->assertTrue($defaultConfig['should_render']);
        $this->assertSame('Designed & Developed by', $defaultConfig['prefix']);
        $this->assertSame('Sanjay Studio Digital', $defaultConfig['name']);
        $this->assertSame('', $defaultConfig['url']);

        // Rejects javascript: XSS URLs and invalid CSS color injection
        $settings->setMany([
            'developer_credit_name' => '<b>Atelier Studio</b><script>alert(1)</script>',
            'developer_credit_url' => 'javascript:alert(document.cookie)',
            'developer_credit_text_color' => 'red; background:url(javascript:alert(1))',
            'developer_credit_hover_color' => '#D8BE8B',
            'developer_credit_open_new_tab' => true,
            'developer_credit_rel_nofollow' => true,
        ]);

        $sanitized = $settings->developerCreditConfig(true);
        $this->assertSame('Atelier Studioalert(1)', $sanitized['name']);
        $this->assertSame('', $sanitized['url']);
        $this->assertSame('', $sanitized['text_color']);
        $this->assertSame('#D8BE8B', $sanitized['hover_color']);
        $this->assertSame('noopener noreferrer nofollow', $sanitized['rel']);

        // Homepage-only visibility hides on non-home pages
        $settings->set('developer_credit_visibility', 'homepage_only');
        $this->assertTrue($settings->developerCreditConfig(true)['should_render']);
        $this->assertFalse($settings->developerCreditConfig(false)['should_render']);

        // Auto-hides when name, note, and logo are all empty
        $settings->setMany([
            'developer_credit_visibility' => 'all_pages',
            'developer_credit_name' => '   ',
            'developer_credit_custom_note' => '',
            'developer_credit_logo_path' => '',
        ]);
        $this->assertFalse($settings->developerCreditConfig(true)['should_render']);

        // Reset restores defaults cleanly
        $settings->resetDeveloperCredit();
        $reset = $settings->developerCreditConfig(true);
        $this->assertTrue($reset['should_render']);
        $this->assertSame('Sanjay Studio Digital', $reset['name']);
    }

    public function test_svg_sanitizer_strips_scripts_foreign_objects_and_inline_event_handlers(): void
    {
        $maliciousSvg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>fetch("//evil.tld")</script><foreignObject><iframe></iframe></foreignObject><a xlink:href="javascript:alert(2)"><rect width="10" height="10" onclick="evil()"/></a></svg>';
        $cleaned = MediaService::sanitizeSvgContent($maliciousSvg);

        $this->assertStringNotContainsString('<script', $cleaned);
        $this->assertStringNotContainsString('foreignObject', $cleaned);
        $this->assertStringNotContainsString('onload=', $cleaned);
        $this->assertStringNotContainsString('onclick=', $cleaned);
        $this->assertStringNotContainsString('javascript:', $cleaned);
        $this->assertStringContainsString('<rect width="10" height="10"', $cleaned);
    }

    public function test_installer_environment_checks_report_php_84_and_writable_paths(): void
    {
        $checks = InstallerState::environmentChecks();
        $this->assertTrue($checks['php_ok']);
        $this->assertTrue($checks['extensions_ok']);
        $this->assertTrue($checks['permissions_ok']);
    }
}
