<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\Role;
use App\Models\SeoRedirect;
use App\Models\SystemNotification;
use App\Models\User;
use Database\Seeders\CoreSystemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase7MarketingCmsSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_cms_blog_contact_newsletter_sitemap_and_seo_redirects(): void
    {
        $this->seed(CoreSystemSeeder::class);

        // Full Storefront HTML render check (Home, Shop, Cart, FAQ, Contact)
        $this->get('/')->assertOk();
        $this->get('/shop')->assertOk();
        $this->get('/cart')->assertOk();
        $this->get('/faq')->assertOk();
        $this->get('/contact')->assertOk();

        // Create CMS Page & Blog Post via Admin
        $admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $admin->roles()->sync([Role::where('slug', 'super-admin')->first()->id]);

        $this->actingAs($admin)->post('/admin/cms/pages', [
            'title' => 'Lifetime Leather Care',
            'page_type' => 'standard',
            'template' => 'default',
            'status' => 'published',
            'content' => '<p>Condition every 6 months with natural beeswax balm.</p>',
        ])->assertRedirect();

        $this->get('/page/lifetime-leather-care')
            ->assertOk()
            ->assertSee('Lifetime Leather Care');

        $this->actingAs($admin)->post('/admin/cms/posts', [
            'title' => 'Inside Our Ahmedabad Tannery',
            'category_name' => 'Craftsmanship',
            'status' => 'published',
            'content' => '<p>Full-grain hides drum-dyed over 28 days.</p>',
        ])->assertRedirect();

        $this->get('/blog/inside-our-ahmedabad-tannery')
            ->assertOk()
            ->assertSee('Inside Our Ahmedabad Tannery');

        // Newsletter & Contact inquiry -> triggers Admin Notification
        $this->postJson('/newsletter/subscribe', ['email' => 'vip@sanjaybaghouse.com'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->post('/contact', [
            'name' => 'Meera Joshi',
            'email' => 'meera@example.com',
            'subject' => 'Corporate Monogramming for 50 Briefcases',
            'message' => 'Please share bulk lead times.',
        ])->assertRedirect();

        $this->assertTrue(SystemNotification::where('event_type', 'contact_received')->exists());

        // Sitemap & Robots.txt
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('lifetime-leather-care')
            ->assertSee('inside-our-ahmedabad-tannery');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');

        // 301 SEO Redirect + Hit Counter
        $this->actingAs($admin)->post('/admin/seo/redirects', [
            'source_path' => '/legacy-briefcases',
            'target_url' => '/shop',
            'status_code' => 301,
        ])->assertRedirect();

        $this->get('/legacy-briefcases')->assertRedirect('/shop');
        $this->assertSame(1, SeoRedirect::where('source_path', '/legacy-briefcases')->first()->hits_count);
    }
}
