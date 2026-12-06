<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayStart = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        // Core Order & Revenue KPIs (single conditional aggregate query)
        $orderStats = Order::query()
            ->selectRaw('
                COUNT(*) as total_orders,
                COALESCE(SUM(total), 0) as total_sales,
                COALESCE(SUM(CASE WHEN order_status != "cancelled" THEN total ELSE 0 END), 0) as net_sales,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today_orders,
                COALESCE(SUM(CASE WHEN created_at >= ? THEN total ELSE 0 END), 0) as today_sales,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as month_orders,
                COALESCE(SUM(CASE WHEN created_at >= ? THEN total ELSE 0 END), 0) as month_sales,
                SUM(CASE WHEN is_fraud = 1 THEN 1 ELSE 0 END) as fraud_orders
            ', [$todayStart, $todayStart, $monthStart, $monthStart])
            ->first();

        $totalOrders = (int) ($orderStats->total_orders ?? 0);
        $totalSales = (float) ($orderStats->total_sales ?? 0);
        $netSales = (float) ($orderStats->net_sales ?? 0);
        $todayOrders = (int) ($orderStats->today_orders ?? 0);
        $todaySales = (float) ($orderStats->today_sales ?? 0);
        $monthOrders = (int) ($orderStats->month_orders ?? 0);
        $monthSales = (float) ($orderStats->month_sales ?? 0);
        $fraudOrders = (int) ($orderStats->fraud_orders ?? 0);
        $avgOrderValue = $totalOrders > 0 ? round($totalSales / $totalOrders, 2) : 0.0;

        // Entity counts
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::where('is_active', true)->count();
        $totalReviews = Review::count();
        $activeCoupons = Coupon::where('is_active', true)->count();

        // Low Stock Products
        $lowStockProducts = Product::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(5)
            ->get(['id', 'name', 'stock', 'price', 'image']);
        $lowStockCount = Product::where('stock', '<=', 10)->count();

        // Order Status Breakdown
        $rawStatusCounts = Order::query()
            ->selectRaw('order_status, COUNT(*) as total_count')
            ->groupBy('order_status')
            ->pluck('total_count', 'order_status');

        $statusSummary = [
            'pending' => (int) ($rawStatusCounts['pending'] ?? 0),
            'confirmed' => (int) ($rawStatusCounts['confirmed'] ?? 0),
            'processing' => (int) ($rawStatusCounts['processing'] ?? 0),
            'shipped' => (int) ($rawStatusCounts['shipped'] ?? 0),
            'delivered' => (int) ($rawStatusCounts['delivered'] ?? 0),
            'cancelled' => (int) ($rawStatusCounts['cancelled'] ?? 0),
        ];

        // Shipping Zone Breakdown
        $rawShipping = Order::query()
            ->selectRaw('shipping_method, COUNT(*) as total_count')
            ->groupBy('shipping_method')
            ->pluck('total_count', 'shipping_method');

        $insideDhakaOrders = (int) ($rawShipping['inside_dhaka'] ?? 0);
        $outsideDhakaOrders = (int) ($rawShipping['outside_dhaka'] ?? 0);

        // 14-Day Revenue & Orders Trend (DB-agnostic)
        $trendStart = now()->subDays(13)->startOfDay();
        $recentTrendOrders = Order::query()
            ->where('created_at', '>=', $trendStart)
            ->get(['total', 'created_at']);

        $dailyBuckets = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dailyBuckets[$day->format('Y-m-d')] = [
                'label' => $day->format('M d'),
                'orders' => 0,
                'sales' => 0.0,
            ];
        }

        foreach ($recentTrendOrders as $ord) {
            if (! $ord->created_at) {
                continue;
            }
            $key = $ord->created_at->format('Y-m-d');
            if (isset($dailyBuckets[$key])) {
                $dailyBuckets[$key]['orders']++;
                $dailyBuckets[$key]['sales'] += (float) $ord->total;
            }
        }

        $trendLabels = array_column($dailyBuckets, 'label');
        $trendOrderCounts = array_column($dailyBuckets, 'orders');
        $trendSalesTotals = array_map(fn ($v) => round($v, 2), array_column($dailyBuckets, 'sales'));

        // Top Selling Products (by actual order items)
        $topProducts = OrderItem::query()
            ->selectRaw('product_id, MAX(product_name) as product_name, MAX(product_image) as product_image, SUM(quantity) as units_sold, SUM(line_total) as total_revenue')
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        // Traffic / UTM Source Summary
        $utmSummary = Order::query()
            ->selectRaw("COALESCE(NULLIF(utm_source, ''), 'direct') as source, COUNT(*) as total_orders, COALESCE(SUM(total), 0) as revenue")
            ->groupBy('source')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        // Recent Orders
        $recentOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->limit(8)
            ->get();

        return view('backend.dashboard.index', compact(
            'totalOrders',
            'totalSales',
            'netSales',
            'todayOrders',
            'todaySales',
            'monthOrders',
            'monthSales',
            'fraudOrders',
            'avgOrderValue',
            'totalUsers',
            'totalProducts',
            'activeProducts',
            'totalCategories',
            'totalReviews',
            'activeCoupons',
            'lowStockProducts',
            'lowStockCount',
            'statusSummary',
            'insideDhakaOrders',
            'outsideDhakaOrders',
            'trendLabels',
            'trendOrderCounts',
            'trendSalesTotals',
            'topProducts',
            'utmSummary',
            'recentOrders',
        ));
    }
}
