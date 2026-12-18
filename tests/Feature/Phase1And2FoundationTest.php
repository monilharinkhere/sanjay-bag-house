<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Services\RbacService;
use App\Services\SettingsService;
use App\Services\ThemeService;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase1And2FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(RbacService::class)->syncPermissionsAndRoles();
        app(SettingsService::class)->seedDefaults();
        app(ThemeService::class)->seedPresets();
    }

    public function test_seven_default_roles_and_granular_permissions_are_synced(): void
    {
        $expectedSlugs = [
            'super-admin', 'store-manager', 'product-manager', 'order-manager',
            'marketing-manager', 'content-manager', 'customer-support',
        ];

        foreach ($expectedSlugs as $slug) {
            $this->assertDatabaseHas('roles', ['slug' => $slug, 'is_system' => true]);
        }

        $productMgr = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $productMgr->roles()->sync([Role::where('slug', 'product-manager')->first()->id]);

        $this->assertTrue($productMgr->hasPermission('products.create'));
        $this->assertTrue($productMgr->hasPermission('inventory.edit'));
        $this->assertFalse($productMgr->hasPermission('payments.manage'));
        $this->assertFalse($productMgr->hasPermission('roles.delete'));
    }

    public function test_admin_login_and_rbac_permission_enforcement(): void
    {
        $supportStaff = User::factory()->create([
            'email' => 'support@test.com',
            'password' => 'SecretPass123!',
            'is_admin' => true,
            'status' => 'active',
        ]);
        $supportStaff->roles()->sync([Role::where('slug', 'customer-support')->first()->id]);

        $response = $this->post('/admin/login', [
            'email' => 'support@test.com',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($supportStaff);

        // Customer support cannot modify business settings or roles
        $this->post('/admin/settings', ['store_name' => 'Unauthorized Change'])
            ->assertStatus(403);
        $this->post('/admin/roles', ['name' => 'Hacker Role'])
            ->assertStatus(403);
    }

    public function test_totp_two_factor_authentication_verification_and_challenge(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $validCode = $totp->currentCode($secret);

        $this->assertTrue($totp->verify($secret, $validCode));
        $this->assertFalse($totp->verify($secret, '000000') && $validCode !== '000000');

        $admin = User::factory()->create([
            'email' => 'secureadmin@test.com',
            'password' => 'AdminPass123!',
            'is_admin' => true,
            'status' => 'active',
            'two_factor_enabled' => true,
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => ['ABCD-EFGH'],
        ]);
        $admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);

        // Sign in redirects to 2FA challenge
        $this->post('/admin/login', [
            'email' => 'secureadmin@test.com',
            'password' => 'AdminPass123!',
        ])->assertRedirect('/admin/2fa/challenge');

        // Unverified 2FA session cannot update settings
        $this->post('/admin/settings', ['store_name' => 'Blocked'])
            ->assertRedirect('/admin/2fa/challenge');

        // Verify TOTP code unlocks admin access
        $this->post('/admin/2fa/challenge', ['code' => $validCode])
            ->assertRedirect('/admin');

        $this->post('/admin/settings', ['store_name' => 'Atelier Prestige'])
            ->assertRedirect();

        $this->assertSame('Atelier Prestige', app(SettingsService::class)->get('store_name'));
    }

    public function test_six_theme_presets_and_css_variables_compile_properly(): void
    {
        $themeService = app(ThemeService::class);
        $this->assertSame(6, \App\Models\ThemePreset::count());

        $css = $themeService->cssVariables();
        $this->assertStringContainsString('--color-primary:', $css);
        $this->assertStringContainsString('--font-heading:', $css);
    }
}
