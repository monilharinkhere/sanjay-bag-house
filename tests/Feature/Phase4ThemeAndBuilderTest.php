<?php

namespace Tests\Feature;

use App\Models\BuilderRevision;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Role;
use App\Models\ThemePreset;
use App\Models\User;
use App\Services\BuilderService;
use App\Services\RbacService;
use App\Services\ThemeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4ThemeAndBuilderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        app(RbacService::class)->syncPermissionsAndRoles();
        $this->admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $this->admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);
    }

    public function test_visual_builder_supports_27_sections_draft_publish_and_revision_rollback(): void
    {
        $builder = app(BuilderService::class);
        $this->assertGreaterThanOrEqual(27, count($builder->sectionCatalog()));

        // Add two sections to 'home'
        $this->actingAs($this->admin)->post('/admin/builder/sections', [
            'page_key' => 'home',
            'section_type' => 'hero_fullscreen',
        ])->assertRedirect();

        $this->actingAs($this->admin)->post('/admin/builder/sections', [
            'page_key' => 'home',
            'section_type' => 'bento_showcase',
        ])->assertRedirect();

        // Initial publish so both have a live published snapshot
        $this->actingAs($this->admin)->post('/admin/builder/publish', [
            'page_key' => 'home',
            'revision_label' => 'Initial Launch',
        ])->assertRedirect();

        $hero = PageSection::where('section_type', 'hero_fullscreen')->firstOrFail();

        // Update draft headline without publishing yet -> live visitors still see old snapshot!
        $this->actingAs($this->admin)->put("/admin/builder/sections/{$hero->id}", [
            'title' => 'Hero Block',
            'layout_variant' => 'centered',
            'is_visible' => 1,
            'visible_desktop' => 1,
            'visible_tablet' => 1,
            'visible_mobile' => 1,
            'content' => ['title' => 'Draft Unpublished Headline'],
        ])->assertRedirect();

        $hero->refresh();
        $this->assertSame('Draft Unpublished Headline', $hero->resolvedData(true)['content']['title']);
        $this->assertNotSame('Draft Unpublished Headline', $hero->resolvedData(false)['content']['title']);

        // Publish Revision #2
        $this->actingAs($this->admin)->post('/admin/builder/publish', [
            'page_key' => 'home',
            'revision_label' => 'Headline Update',
        ])->assertRedirect();

        $rev2 = BuilderRevision::latest('id')->firstOrFail();
        $hero->refresh();
        $this->assertSame('Draft Unpublished Headline', $hero->resolvedData(false)['content']['title']);

        // Delete a section, then rollback to Revision #2
        PageSection::where('section_type', 'bento_showcase')->delete();
        $this->assertSame(1, PageSection::where('page_key', 'home')->count());

        $this->actingAs($this->admin)->post("/admin/builder/revisions/{$rev2->id}/rollback")
            ->assertRedirect();

        $this->assertSame(2, PageSection::where('page_key', 'home')->count());
    }

    public function test_theme_studio_switches_presets_and_updates_tokens_preserving_catalog(): void
    {
        $themeService = app(ThemeService::class);
        $themeService->seedPresets();

        Product::create([
            'name' => 'Signature Duffel',
            'slug' => 'signature-duffel',
            'sku' => 'SBH-DFL-01',
            'regular_price' => 11000,
            'stock_quantity' => 5,
            'status' => 'published',
            'visibility' => 'visible',
        ]);

        $editorial = ThemePreset::where('slug', 'bold-editorial')->firstOrFail();
        $this->actingAs($this->admin)->post("/admin/theme/{$editorial->id}/activate")->assertRedirect();

        $this->assertSame('bold-editorial', $themeService->active()['slug']);
        $this->assertSame(1, Product::count());

        // Update token color & custom CSS
        $this->actingAs($this->admin)->put("/admin/theme/{$editorial->id}/tokens", [
            'primary_color' => '#123456',
            'custom_css' => '.atelier-badge { letter-spacing: 0.2em; }',
        ])->assertRedirect();

        $this->assertStringContainsString('#123456', $themeService->cssVariables());
        $this->assertStringContainsString('.atelier-badge', $themeService->cssVariables());
    }

    public function test_homepage_renders_sliding_campaign_posters_awards_and_our_clients(): void
    {
        $builder = app(BuilderService::class);
        $catalog = $builder->sectionCatalog();

        $this->assertArrayHasKey('poster_carousel', $catalog);
        $this->assertArrayHasKey('awards_recognition', $catalog);
        $this->assertArrayHasKey('our_clients', $catalog);

        $builder->seedDefaultHomeLayout($this->admin->id);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('poster-heritage-atelier.jpg', false);
        $response->assertSee('poster-grand-tour-luggage.jpg', false);
        $response->assertSee('Campaign Editions');
        $response->assertSee('Awards & Craft Laurels');
        $response->assertSee('Our Clients & Partners');
        $response->assertSee('Sabarmati Executive Aviation');
    }
}
