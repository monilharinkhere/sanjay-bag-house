<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\DashboardPreference;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public const DEFAULT_WIDGETS = [
        'kpi_cards' => 'Executive KPI Summary',
        'revenue_chart' => 'Revenue & Order Velocity Trend',
        'status_breakdown' => 'Order Lifecycle Breakdown',
        'best_products' => 'Best-Selling Products',
        'best_categories' => 'Top Performing Categories',
        'recent_orders' => 'Recent Orders',
        'stock_alerts' => 'Low & Out-of-Stock Alerts',
        'payment_discounts' => 'Payment Methods & Discount Performance',
        'recent_customers' => 'Recent Customer Registrations',
    ];

    public function index(Request $request): View
    {
        $user = Auth::user();
        $pref = DashboardPreference::firstOrCreate(
            ['user_id' => $user->id],
            [
                'visible_widgets' => array_keys(self::DEFAULT_WIDGETS),
                'widget_order' => array_keys(self::DEFAULT_WIDGETS),
                'default_range' => '30d',
            ]
        );

        $range = $request->query('range', $pref->default_range ?: '30d');
        [$startDate, $endDate, $prevStart, $prevEnd, $rangeLabel] = $this->resolveDateRange($range);

        // Current period valid revenue orders (exclude cancelled/refunded)
        $validOrdersQuery = Order::query()->whereNotIn('status', ['cancelled', 'refunded']);
        $periodValidQuery = (clone $validOrdersQuery)->whereBetween('created_at', [$startDate, $endDate]);
        $prevValidQuery = (clone $validOrdersQuery)->whereBetween('created_at', [$prevStart, $prevEnd]);

        $totalRevenue = (float) (clone $periodValidQuery)->sum('grand_total');
        $prevRevenue = (float) (clone $prevValidQuery)->sum('grand_total');
        $revenueDelta = $this->percentDelta($totalRevenue, $prevRevenue);

        $allPeriodOrders = Order::query()->whereBetween('created_at', [$startDate, $endDate]);
        $prevPeriodOrders = Order::query()->whereBetween('created_at', [$prevStart, $prevEnd]);

        $totalOrders = (clone $allPeriodOrders)->count();
        $prevOrders = (clone $prevPeriodOrders)->count();
        $ordersDelta = $this->percentDelta($totalOrders, $prevOrders);

        $validOrderCount = (clone $periodValidQuery)->count();
        $averageOrderValue = $validOrderCount > 0 ? round($totalRevenue / $validOrderCount, 2) : 0.0;

        $totalCustomers = User::where('is_admin', false)->count();
        $newCustomersInPeriod = User::where('is_admin', false)->whereBetween('created_at', [$startDate, $endDate])->count();
        $totalProducts = Product::count();

        // Status counts (all-time active operational + period summary)
        $pendingOrders = Order::whereIn('status', ['pending', 'confirmed', 'processing', 'packed'])->count();
        $completedOrders = Order::where('status', 'delivered')->whereBetween('created_at', [$startDate, $endDate])->count();
        $cancelledOrders = Order::where('status', 'cancelled')->whereBetween('created_at', [$startDate, $endDate])->count();
        $returnedOrders = Order::whereIn('status', ['return_requested', 'returned', 'refunded'])->whereBetween('created_at', [$startDate, $endDate])->count();

        // Monthly & Yearly Comparison
        $thisMonthRevenue = (float) (clone $validOrdersQuery)->whereBetween('created_at', [now()->startOfMonth(), now()])->sum('grand_total');
        $lastMonthRevenue = (float) (clone $validOrdersQuery)->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('grand_total');
        $momGrowth = $this->percentDelta($thisMonthRevenue, $lastMonthRevenue);

        $thisYearRevenue = (float) (clone $validOrdersQuery)->whereBetween('created_at', [now()->startOfYear(), now()])->sum('grand_total');
        $lastYearRevenue = (float) (clone $validOrdersQuery)->whereBetween('created_at', [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()])->sum('grand_total');
        $yoyGrowth = $this->percentDelta($thisYearRevenue, $lastYearRevenue);

        // Daily / Bucketed Revenue Trend (portable across MySQL, MariaDB & SQLite)
        $trendSeries = $this->buildRevenueTrend($startDate, $endDate);

        // Best-Selling Products
        $bestSellingProducts = OrderItem::query()
            ->select('product_id', 'product_name', 'sku', DB::raw('SUM(quantity) as units_sold'), DB::raw('SUM(line_total) as revenue'))
            ->whereHas('order', fn ($q) => $q->whereNotIn('status', ['cancelled', 'refunded'])->whereBetween('created_at', [$startDate, $endDate]))
            ->groupBy('product_id', 'product_name', 'sku')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        // Best-Performing Categories
        $bestCategories = Category::query()
            ->select('categories.id', 'categories.name', 'categories.slug', DB::raw('COALESCE(SUM(order_items.line_total), 0) as category_revenue'), DB::raw('COALESCE(SUM(order_items.quantity), 0) as units_sold'))
            ->leftJoin('products', 'products.primary_category_id', '=', 'categories.id')
            ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('orders', function ($join) use ($startDate, $endDate) {
                $join->on('orders.id', '=', 'order_items.order_id')
                    ->whereNotIn('orders.status', ['cancelled', 'refunded'])
                    ->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->groupBy('categories.id', 'categories.name', 'categories.slug')
            ->orderByDesc('category_revenue')
            ->limit(6)
            ->get();

        // Payment Method Statistics
        $paymentStats = Order::query()
            ->select('payment_method_code', 'payment_method_title', DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(grand_total) as total_amount'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotIn('status', ['cancelled'])
            ->groupBy('payment_method_code', 'payment_method_title')
            ->orderByDesc('total_amount')
            ->get();

        // Discount Performance
        $discountedOrdersCount = (clone $periodValidQuery)->where('discount_total', '>', 0)->count();
        $totalDiscountGiven = (float) (clone $periodValidQuery)->sum('discount_total');
        $topCoupons = Order::query()
            ->select('coupon_code', DB::raw('COUNT(*) as uses'), DB::raw('SUM(discount_total) as savings'), DB::raw('SUM(grand_total) as net_revenue'))
            ->whereNotNull('coupon_code')
            ->where('coupon_code', '!=', '')
            ->whereNotIn('status', ['cancelled'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('coupon_code')
            ->orderByDesc('uses')
            ->limit(5)
            ->get();

        // Inventory Alerts
        $outOfStockProducts = Product::where('manage_stock', true)->where('stock_quantity', '<=', 0)->orderBy('updated_at', 'desc')->limit(6)->get();
        $lowStockProducts = Product::where('manage_stock', true)
            ->where('stock_quantity', '>', 0)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->limit(6)
            ->get();

        // Recent Orders & Customers
        $recentOrders = Order::with('user')->latest()->limit(8)->get();
        $recentCustomers = User::where('is_admin', false)->latest()->limit(6)->get();

        return view('admin.dashboard', [
            'range' => $range,
            'rangeLabel' => $rangeLabel,
            'widgetsCatalog' => self::DEFAULT_WIDGETS,
            'visibleWidgets' => $pref->visible_widgets ?? array_keys(self::DEFAULT_WIDGETS),
            'metrics' => [
                'total_revenue' => $totalRevenue,
                'revenue_delta' => $revenueDelta,
                'total_orders' => $totalOrders,
                'orders_delta' => $ordersDelta,
                'average_order_value' => $averageOrderValue,
                'total_customers' => $totalCustomers,
                'new_customers' => $newCustomersInPeriod,
                'total_products' => $totalProducts,
                'pending_orders' => $pendingOrders,
                'completed_orders' => $completedOrders,
                'cancelled_orders' => $cancelledOrders,
                'returned_orders' => $returnedOrders,
                'this_month_revenue' => $thisMonthRevenue,
                'mom_growth' => $momGrowth,
                'this_year_revenue' => $thisYearRevenue,
                'yoy_growth' => $yoyGrowth,
                'discounted_orders' => $discountedOrdersCount,
                'total_discount_given' => $totalDiscountGiven,
            ],
            'trendSeries' => $trendSeries,
            'bestSellingProducts' => $bestSellingProducts,
            'bestCategories' => $bestCategories,
            'paymentStats' => $paymentStats,
            'topCoupons' => $topCoupons,
            'outOfStockProducts' => $outOfStockProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders' => $recentOrders,
            'recentCustomers' => $recentCustomers,
        ]);
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'visible_widgets' => ['nullable', 'array'],
            'visible_widgets.*' => ['string'],
            'default_range' => ['required', 'in:7d,30d,90d,365d,all'],
        ]);

        DashboardPreference::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'visible_widgets' => $data['visible_widgets'] ?? array_keys(self::DEFAULT_WIDGETS),
                'default_range' => $data['default_range'],
            ]
        );

        return redirect()->route('admin.dashboard', ['range' => $data['default_range']])
            ->with('success', 'Dashboard widget layout updated.');
    }

    public function exportReport(Request $request): StreamedResponse
    {
        $range = $request->query('range', '30d');
        [$startDate, $endDate] = $this->resolveDateRange($range);

        $orders = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        $filename = 'sales-report-'.$range.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Order Number', 'Invoice Number', 'Date', 'Customer', 'Email',
                'Status', 'Payment Status', 'Payment Method', 'Subtotal', 'Discount',
                'Shipping', 'Tax', 'Grand Total', 'Coupon',
            ]);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number,
                    $o->invoice_number,
                    $o->created_at?->toDateTimeString(),
                    $o->customer_name,
                    $o->customer_email,
                    $o->status,
                    $o->payment_status,
                    $o->payment_method_title,
                    $o->subtotal,
                    $o->discount_total,
                    $o->shipping_total,
                    $o->tax_total,
                    $o->grand_total,
                    $o->coupon_code,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function commandSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['products' => [], 'orders' => [], 'customers' => [], 'pages' => []]);
        }

        $like = "%{$q}%";

        return response()->json([
            'orders' => Order::where('order_number', 'like', $like)
                ->orWhere('customer_name', 'like', $like)
                ->orWhere('customer_email', 'like', $like)
                ->latest()->limit(5)->get(['id', 'order_number', 'customer_name', 'status']),
            'products' => Product::where('name', 'like', $like)
                ->orWhere('sku', 'like', $like)
                ->latest()->limit(5)->get(['id', 'name', 'sku']),
            'customers' => User::where('is_admin', false)
                ->where(fn ($sub) => $sub->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->latest()->limit(5)->get(['id', 'name', 'email']),
            'pages' => CmsPage::where('title', 'like', $like)
                ->limit(4)->get(['id', 'title', 'slug']),
        ]);
    }

    private function resolveDateRange(string $range): array
    {
        $end = now()->endOfDay();

        return match ($range) {
            '7d' => [now()->subDays(6)->startOfDay(), $end, now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay(), 'Last 7 Days'],
            '90d' => [now()->subDays(89)->startOfDay(), $end, now()->subDays(179)->startOfDay(), now()->subDays(90)->endOfDay(), 'Last 90 Days'],
            '365d' => [now()->subDays(364)->startOfDay(), $end, now()->subDays(729)->startOfDay(), now()->subDays(365)->endOfDay(), 'Last 12 Months'],
            'all' => [Carbon::create(2020, 1, 1), $end, Carbon::create(2015, 1, 1), Carbon::create(2019, 12, 31), 'All Time'],
            default => [now()->subDays(29)->startOfDay(), $end, now()->subDays(59)->startOfDay(), now()->subDays(30)->endOfDay(), 'Last 30 Days'],
        };
    }

    private function percentDelta(float|int $current, float|int $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function buildRevenueTrend(Carbon $start, Carbon $end): array
    {
        $days = max(1, min(30, (int) $start->diffInDays($end) + 1));
        $windowStart = (clone $end)->subDays($days - 1)->startOfDay();

        $orders = Order::query()
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->whereBetween('created_at', [$windowStart, $end])
            ->get(['created_at', 'grand_total']);

        $buckets = [];
        for ($i = 0; $i < $days; $i++) {
            $d = (clone $windowStart)->addDays($i);
            $key = $d->format('Y-m-d');
            $buckets[$key] = [
                'date' => $d->format('d M'),
                'revenue' => 0.0,
                'orders' => 0,
            ];
        }

        foreach ($orders as $order) {
            $key = $order->created_at?->format('Y-m-d');
            if ($key && isset($buckets[$key])) {
                $buckets[$key]['revenue'] = round($buckets[$key]['revenue'] + (float) $order->grand_total, 2);
                $buckets[$key]['orders']++;
            }
        }

        return array_values($buckets);
    }
}
