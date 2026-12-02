<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Wishlist;
use App\Services\BuilderService;
use App\Services\CollectionService;
use App\Services\SettingsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(Request $request, BuilderService $builder): View
    {
        $pageKey = (string) $request->query('builder_page', 'home');
        if ($pageKey === 'home') {
            $builder->seedDefaultHomeLayout();
        }

        $previewDraft = $request->query('builder_preview') === 'draft'
            && $request->user()
            && $request->user()->hasPermission('builder.view');

        $sections = PageSection::where('page_key', $pageKey)
            ->where('is_enabled', true)
            ->when(! $previewDraft, fn ($q) => $q->where(function ($sq) {
                $sq->where('status', 'published')->orWhereNotNull('published_snapshot');
            }))
            ->orderBy('sort_order')
            ->get();

        $blocks = $sections->map(fn (PageSection $sec) => $builder->hydrateSectionData($sec, $previewDraft));

        return view('storefront.home', [
            'blocks' => $blocks,
            'previewDraft' => $previewDraft,
        ]);
    }

    public function shop(Request $request): View
    {
        $query = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'brand']);
        $this->applyCatalogFilters($query, $request);

        return view('storefront.shop', [
            'title' => $request->filled('q') ? 'Search: '.$request->string('q') : 'All Pieces',
            'subtitle' => 'Explore handcrafted luggage, executive briefcases, backpacks, and everyday leather goods.',
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::visible()->whereNull('parent_id')->with('children')->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_visible', true)->orderBy('name')->get(),
            'activeCategory' => null,
        ]);
    }

    public function category(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)->where('is_visible', true)->with('children')->firstOrFail();
        $catIds = array_merge([$category->id], $category->children->pluck('id')->all());

        $query = Product::publishedForStorefront()->with(['primaryCategory', 'variants', 'brand'])
            ->where(function (Builder $q) use ($catIds) {
                $q->whereIn('primary_category_id', $catIds)
                    ->orWhereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $catIds));
            });

        $this->applyCatalogFilters($query, $request);

        return view('storefront.shop', [
            'title' => $category->name,
            'subtitle' => $category->description,
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::visible()->whereNull('parent_id')->with('children')->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_visible', true)->orderBy('name')->get(),
            'activeCategory' => $category,
            'metaTitle' => $category->meta_title ?: $category->name,
            'metaDescription' => $category->meta_description ?: $category->description,
        ]);
    }

    public function collectionsIndex(): View
    {
        $collections = Collection::where('is_visible', true)->orderByDesc('is_featured')->orderBy('sort_order')->get();

        return view('storefront.collections', ['collections' => $collections]);
    }

    public function collection(Request $request, string $slug, CollectionService $collectionService): View
    {
        $collection = Collection::where('slug', $slug)->where('is_visible', true)->firstOrFail();
        $query = $collectionService->queryForCollection($collection)->with(['primaryCategory', 'variants', 'brand']);
        $this->applyCatalogFilters($query, $request);

        return view('storefront.shop', [
            'title' => $collection->name,
            'subtitle' => $collection->description,
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::visible()->whereNull('parent_id')->with('children')->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_visible', true)->orderBy('name')->get(),
            'activeCategory' => null,
            'activeCollection' => $collection,
            'metaTitle' => $collection->meta_title ?: $collection->name,
            'metaDescription' => $collection->meta_description ?: $collection->description,
        ]);
    }

    public function product(Request $request, string $slug, SettingsService $settings): View
    {
        $product = Product::publishedForStorefront()
            ->with([
                'images',
                'variants' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
                'primaryCategory.parent',
                'brand',
                'approvedReviews',
                'relatedProducts',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('views_count');

        // Track recently viewed products in session
        $recentIds = collect(session('recently_viewed', []))
            ->reject(fn ($id) => (int) $id === $product->id)
            ->prepend($product->id)
            ->take(8)
            ->values()
            ->all();
        session(['recently_viewed' => $recentIds]);

        $related = $product->relatedProducts()->publishedForStorefront()->with(['primaryCategory', 'variants'])->take(4)->get();
        if ($related->isEmpty() && $product->primary_category_id) {
            $related = Product::publishedForStorefront()
                ->with(['primaryCategory', 'variants'])
                ->where('primary_category_id', $product->primary_category_id)
                ->where('id', '!=', $product->id)
                ->take(4)
                ->get();
        }

        $otherRecentIds = array_values(array_diff($recentIds, [$product->id]));
        $recentlyViewed = ! empty($otherRecentIds)
            ? Product::publishedForStorefront()->with(['primaryCategory', 'variants'])->whereIn('id', array_slice($otherRecentIds, 0, 4))->get()
            : collect();

        $inWishlist = Wishlist::when(
            $request->user(),
            fn ($q) => $q->where('user_id', $request->user()->id),
            fn ($q) => $q->where('session_id', $request->session()->getId())
        )->where('product_id', $product->id)->exists();

        return view('storefront.product', [
            'product' => $product,
            'related' => $related,
            'recentlyViewed' => $recentlyViewed,
            'inWishlist' => $inWishlist,
            'currencyCode' => $settings->get('currency_code', 'INR'),
        ]);
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:100'],
            'reviewer_email' => ['required', 'email', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:140'],
            'comment' => ['required', 'string', 'max:1500'],
        ]);

        $isVerified = Order::where('customer_email', $data['reviewer_email'])
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $request->user()?->id,
            'reviewer_name' => $data['reviewer_name'],
            'reviewer_email' => $data['reviewer_email'],
            'rating' => (int) $data['rating'],
            'title' => $data['title'] ?? null,
            'comment' => $data['comment'],
            'is_verified_purchase' => $isVerified,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted for moderation.');
    }

    public function searchSuggest(Request $request, SettingsService $settings): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $items = Product::publishedForStorefront()
            ->with('primaryCategory')
            ->where(function ($sq) use ($q) {
                $sq->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('material', 'like', "%{$q}%")
                    ->orWhereHas('primaryCategory', fn ($cq) => $cq->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('variants', fn ($vq) => $vq->where('name', 'like', "%{$q}%"));
            })
            ->limit(6)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'category' => $p->primaryCategory?->name,
                'image' => $p->cutoutImageUrl(),
                'url' => route('product.show', $p->slug),
                'formatted_price' => $settings->formatMoney($p->effectivePrice()),
            ]);

        return response()->json($items);
    }

    public function quickView(string $slug, SettingsService $settings): JsonResponse
    {
        $p = Product::publishedForStorefront()->with(['primaryCategory', 'variants'])->where('slug', $slug)->firstOrFail();
        $activeVariants = $p->variants->where('is_active', true)->values();

        return response()->json([
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'category' => $p->primaryCategory?->name ?? 'Atelier Collection',
            'image' => $p->cutoutImageUrl(),
            'formatted_price' => $settings->formatMoney($p->effectivePrice()),
            'short_description' => $p->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $p->description), 160),
            'url' => route('product.show', $p->slug),
            'default_variant_id' => $activeVariants->first()?->id,
            'variants' => $activeVariants->map(fn ($v) => [
                'id' => $v->id,
                'name' => $v->name,
                'formatted_price' => $settings->formatMoney($v->effectivePrice()),
            ])->all(),
        ]);
    }

    public function wishlist(Request $request): View
    {
        $items = Wishlist::with('product.primaryCategory', 'product.variants')
            ->when(
                $request->user(),
                fn ($q) => $q->where('user_id', $request->user()->id),
                fn ($q) => $q->where('session_id', $request->session()->getId())
            )
            ->latest()
            ->get()
            ->pluck('product')
            ->filter();

        return view('storefront.wishlist', ['products' => $items]);
    }

    public function toggleWishlist(Request $request): JsonResponse
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
        $userId = $request->user()?->id;
        $sessionId = $request->session()->getId();

        $existing = Wishlist::when($userId, fn ($q) => $q->where('user_id', $userId), fn ($q) => $q->where('session_id', $sessionId))
            ->where('product_id', $data['product_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            $inWishlist = false;
            $msg = 'Removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
                'product_id' => $data['product_id'],
            ]);
            $inWishlist = true;
            $msg = 'Saved to your wishlist.';
        }

        $count = Wishlist::when($userId, fn ($q) => $q->where('user_id', $userId), fn ($q) => $q->where('session_id', $sessionId))->count();

        return response()->json(['in_wishlist' => $inWishlist, 'count' => $count, 'message' => $msg]);
    }

    private function applyCatalogFilters(Builder $query, Request $request): void
    {
        if ($request->filled('q')) {
            $s = $request->string('q');
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('sku', 'like', "%{$s}%")
                ->orWhere('short_description', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%")
                ->orWhere('material', 'like', "%{$s}%")
                ->orWhereHas('primaryCategory', fn ($cq) => $cq->where('name', 'like', "%{$s}%"))
                ->orWhereHas('variants', fn ($vq) => $vq->where('name', 'like', "%{$s}%")));
        }
        if ($request->filled('category')) {
            $cat = Category::where('slug', $request->string('category'))->first();
            if ($cat) {
                $query->where('primary_category_id', $cat->id);
            }
        }
        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->string('brand'))->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }
        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(sale_price, regular_price) >= ?', [(float) $request->input('min_price')]);
        }
        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(sale_price, regular_price) <= ?', [(float) $request->input('max_price')]);
        }
        if ($request->boolean('in_stock')) {
            $query->where(fn ($q) => $q->where('manage_stock', false)->orWhere('stock_quantity', '>', 0)->orWhere('allow_backorders', true));
        }
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'regular_price');
        }

        match ((string) $request->query('sort', 'featured')) {
            'newest' => $query->latest(),
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'best_selling' => $query->orderByDesc('sales_count'),
            'rating' => $query->orderByDesc('rating_avg'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->latest(),
        };
    }
}
