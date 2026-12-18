<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\FlashSale;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\PromotionalBanner;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MarketingController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'coupons');
        $coupons = Coupon::orderByDesc('id')->get();
        $flashSales = FlashSale::orderByDesc('id')->get();
        $banners = PromotionalBanner::orderBy('sort_order')->orderByDesc('id')->get();
        $subscribers = NewsletterSubscriber::orderByDesc('subscribed_at')->paginate(25);
        $abandonedCarts = Cart::with(['items.product', 'user'])
            ->whereNull('converted_order_id')
            ->whereHas('items')
            ->orderByDesc('last_activity_at')
            ->take(40)
            ->get();
        $products = Product::published()->orderBy('name')->get(['id', 'name', 'sku']);

        return view('admin.marketing.index', compact(
            'tab',
            'coupons',
            'flashSales',
            'banners',
            'subscribers',
            'abandonedCarts',
            'products'
        ));
    }

    public function storeCoupon(Request $request, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'in:percentage,fixed_amount,free_shipping'],
            'value' => ['required', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit_total' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_customer' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $coupon = Coupon::create([
            'code' => strtoupper(trim($data['code'])),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'value' => (float) $data['value'],
            'max_discount_amount' => ($data['max_discount_amount'] ?? null) ?: null,
            'min_order_amount' => (float) ($data['min_order_amount'] ?? 0),
            'usage_limit_total' => ($data['usage_limit_total'] ?? null) ?: null,
            'usage_limit_per_customer' => ($data['usage_limit_per_customer'] ?? null) ?: null,
            'starts_at' => ($data['starts_at'] ?? null) ?: null,
            'expires_at' => ($data['expires_at'] ?? null) ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $audit->record('coupon.created', 'marketing', "Created coupon {$coupon->code}", $coupon);

        return redirect()->route('admin.marketing.index', ['tab' => 'coupons'])->with('success', "Coupon {$coupon->code} created.");
    }

    public function toggleCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', "Coupon {$coupon->code} status updated.");
    }

    public function destroyCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    public function storeFlashSale(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'discount_type' => ['required', 'in:percentage,fixed_amount'],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'product_ids' => ['nullable', 'array'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
        ]);

        FlashSale::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.strtolower(Str::random(4)),
            'subtitle' => $data['subtitle'] ?? null,
            'discount_type' => $data['discount_type'],
            'discount_value' => (float) $data['discount_value'],
            'product_ids' => array_map('intval', $data['product_ids'] ?? []),
            'starts_at' => ($data['starts_at'] ?? null) ?: now(),
            'ends_at' => ($data['ends_at'] ?? null) ?: now()->addDays(3),
            'is_active' => $request->boolean('is_active', true),
            'show_countdown' => $request->boolean('show_countdown', true),
        ]);

        return redirect()->route('admin.marketing.index', ['tab' => 'flash_sales'])->with('success', 'Flash sale campaign created.');
    }

    public function destroyFlashSale(FlashSale $flashSale): RedirectResponse
    {
        $flashSale->delete();

        return back()->with('success', 'Flash sale removed.');
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'placement' => ['required', 'in:announcement_bar,shop_top,cart_drawer,checkout_banner'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'bg_color' => ['nullable', 'string', 'max:24'],
            'text_color' => ['nullable', 'string', 'max:24'],
        ]);

        PromotionalBanner::create(array_merge($data, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('admin.marketing.index', ['tab' => 'banners'])->with('success', 'Promotional banner saved.');
    }

    public function destroyBanner(PromotionalBanner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Promotional banner deleted.');
    }

    public function exportSubscribersCsv(): StreamedResponse
    {
        $rows = NewsletterSubscriber::orderByDesc('subscribed_at')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Status', 'Source', 'Subscribed At']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->email, $r->name, $r->status, $r->source, $r->subscribed_at?->toDateTimeString()]);
            }
            fclose($out);
        }, 'newsletter-subscribers-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }
}
