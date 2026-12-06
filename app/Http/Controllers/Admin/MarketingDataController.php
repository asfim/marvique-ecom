<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketingDataController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $source = trim((string) $request->query('source', ''));

        $baseQuery = Order::query()->where(function ($q) {
            $q->whereNotNull('utm_campaign')
                ->orWhereNotNull('utm_source');
        });

        $stats = (clone $baseQuery)
            ->selectRaw('COUNT(*) as total_orders, COALESCE(SUM(total), 0) as total_revenue, COUNT(DISTINCT utm_campaign) as unique_campaigns')
            ->first();

        $availableSources = (clone $baseQuery)
            ->whereNotNull('utm_source')
            ->where('utm_source', '!=', '')
            ->selectRaw('utm_source, COUNT(*) as cnt')
            ->groupBy('utm_source')
            ->orderByDesc('cnt')
            ->pluck('cnt', 'utm_source');

        $orders = (clone $baseQuery)
            ->when($source !== '', function ($q) use ($source) {
                $q->where('utm_source', $source);
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_no', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('utm_campaign', 'like', "%{$search}%")
                        ->orWhere('utm_source', 'like', "%{$search}%")
                        ->orWhere('utm_content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('backend.marketing.data', compact(
            'orders',
            'stats',
            'availableSources',
            'search',
            'source'
        ));
    }
}
