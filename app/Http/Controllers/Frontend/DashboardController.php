<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::where('user_id', auth()->id());

        return view('frontend.account.dashboard', [
            'totalOrders' => (clone $orders)->count(),
            'activeOrders' => (clone $orders)->whereIn('order_status', ['pending', 'confirmed'])->count(),
            'deliveredOrders' => (clone $orders)->where('order_status', 'delivered')->count(),
            'cancelledOrders' => (clone $orders)->where('order_status', 'cancelled')->count(),
            'recentOrders' => (clone $orders)->with('items')->latest()->take(5)->get(),
        ]);
    }
}
