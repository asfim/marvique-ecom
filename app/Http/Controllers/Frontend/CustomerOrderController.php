<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::where('user_id', auth()->id())->with('items')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                    ->orWhereHas('items', function ($itemQuery) use ($search) {
                        $itemQuery->where('product_name', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = $request->input('per_page', 10);

        if ($perPage === 'all') {
            $orders = $query->paginate($query->count() ?: 10);
        } else {
            $perPage = in_array((int) $perPage, [10, 20, 30, 50]) ? (int) $perPage : 10;
            $orders = $query->paginate($perPage);
        }

        return view('frontend.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_if($order->user_id !== auth()->id(), 404);

        $order->load('items');

        return view('frontend.orders.show', compact('order'));
    }

    public function cancelRequests(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->whereNotNull('cancel_request_status')
            ->latest('cancel_requested_at')
            ->paginate(10);

        return view('frontend.account.cancel-requests', compact('orders'));
    }

    public function requestCancel(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== auth()->id(), 404);

        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        if (! $order->canRequestCancel()) {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        $order->update([
            'cancel_request_status' => 'pending',
            'cancel_reason' => $validated['cancel_reason'],
            'cancel_requested_at' => now(),
        ]);

        return back()->with('success', 'Your cancel request has been sent. We will review it shortly.');
    }
}
