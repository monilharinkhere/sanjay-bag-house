<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Collection;
use App\Models\ContactSubmission;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\PageSection;
use App\Models\Product;
use App\Services\BuilderService;
use App\Services\NotificationService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function page(string $slug, BuilderService $builder): View
    {
        $page = CmsPage::published()->where('slug', $slug)->firstOrFail();

        $blocks = $page->template === 'builder'
            ? PageSection::where('page_key', 'page:'.$page->slug)
                ->where('is_enabled', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn ($s) => $builder->hydrateSectionData($s))
            : collect();

        return view('storefront.page', compact('page', 'blocks'));
    }

    public function blogIndex(Request $request): View
    {
        $category = trim((string) $request->query('category', ''));

        $posts = BlogPost::published()
            ->with('author')
            ->when($category !== '', fn ($q) => $q->where('category_name', $category))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $categories = BlogPost::published()
            ->select('category_name')
            ->distinct()
            ->pluck('category_name');

        return view('storefront.blog.index', compact('posts', 'categories', 'category'));
    }

    public function blogShow(string $slug): View
    {
        $post = BlogPost::published()->with('author')->where('slug', $slug)->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('storefront.blog.show', compact('post', 'relatedPosts'));
    }

    public function faq(): View
    {
        $faqsByCategory = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('storefront.faq', compact('faqsByCategory'));
    }

    public function contact(): View
    {
        return view('storefront.contact');
    }

    public function submitContact(Request $request, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:190'],
            'order_number' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $submission = ContactSubmission::create(array_merge($data, [
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]));

        $notifications->notifyAdmins(
            'contact_received',
            'New Concierge Inquiry: '.$submission->subject,
            "From {$submission->name} ({$submission->email})",
            '/admin/cms?tab=inbox',
            'info'
        );

        return back()->with('success', 'Thank you for reaching out. Our concierge desk will respond within 1 business day.');
    }

    public function subscribeNewsletter(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($data['email']))],
            [
                'name' => $data['name'] ?? null,
                'status' => 'subscribed',
                'source' => 'storefront',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Welcome to the Sanjay Bag House Private Journal.']);
        }

        return back()->with('success', 'Welcome to the Sanjay Bag House Private Journal.');
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('shop'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('collections.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('faq'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        foreach (Category::where('is_visible', true)->get(['slug', 'updated_at']) as $cat) {
            $urls[] = ['loc' => route('category.show', $cat->slug), 'priority' => '0.8', 'lastmod' => $cat->updated_at?->toAtomString()];
        }

        foreach (Collection::where('is_visible', true)->get(['slug', 'updated_at']) as $col) {
            $urls[] = ['loc' => route('collection.show', $col->slug), 'priority' => '0.8', 'lastmod' => $col->updated_at?->toAtomString()];
        }

        foreach (Product::published()->get(['slug', 'updated_at']) as $prod) {
            $urls[] = ['loc' => route('product.show', $prod->slug), 'priority' => '0.9', 'lastmod' => $prod->updated_at?->toAtomString()];
        }

        foreach (CmsPage::published()->get(['slug', 'updated_at']) as $page) {
            $urls[] = ['loc' => route('page.show', $page->slug), 'priority' => '0.6', 'lastmod' => $page->updated_at?->toAtomString()];
        }

        foreach (BlogPost::published()->get(['slug', 'updated_at']) as $post) {
            $urls[] = ['loc' => route('blog.show', $post->slug), 'priority' => '0.7', 'lastmod' => $post->updated_at?->toAtomString()];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.htmlspecialchars($u['loc'], ENT_XML1).'</loc>'."\n";
            if (! empty($u['lastmod'])) {
                $xml .= '    <lastmod>'.$u['lastmod'].'</lastmod>'."\n";
            }
            if (! empty($u['changefreq'])) {
                $xml .= '    <changefreq>'.$u['changefreq'].'</changefreq>'."\n";
            }
            $xml .= '    <priority>'.($u['priority'] ?? '0.5').'</priority>'."\n";
            $xml .= '  </url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(SettingsService $settings): Response
    {
        $custom = trim((string) $settings->get('robots_txt_custom', ''));
        if ($custom !== '') {
            return response($custom, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
        }

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /account',
            'Disallow: /install',
            '',
            'Sitemap: '.route('sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
