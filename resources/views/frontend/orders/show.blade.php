@extends('layouts.app')

@section('title', 'Order ' . $order->invoice_no)

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('user.orders.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 hover:text-stone-900">← Back to Orders</a>
        </div>

        <div class="bg-white border border-stone-200 p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap justify-between items-center pb-5 mb-6 border-b border-stone-100 gap-4">
                <div>
                    <h1 class="text-2xl font-serif text-stone-900">{{ $order->invoice_no }}</h1>
                    <p class="text-xs text-stone-500 mt-1">Placed on {{ $order->created_at?->format('M d, Y h:i A') }}</p>
                </div>
                <span class="px-3 py-1 bg-stone-900 text-white text-[10px] font-bold uppercase tracking-widest">{{ $order->order_status }}</span>
            </div>

            <div class="space-y-3 mb-6">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center text-xs py-2 border-b border-stone-100">
                        <div>
                            <p class="font-bold text-stone-900">{{ $item->product_name }}</p>
                            <p class="text-stone-500">Qty: {{ $item->quantity }} × ৳{{ number_format((float) $item->price, 0) }}</p>
                        </div>
                        <p class="font-bold text-stone-900">৳{{ number_format((float) $item->line_total, 0) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="space-y-2 text-xs text-stone-600 mb-6">
                <div class="flex justify-between"><span>Subtotal</span><span class="font-bold text-stone-900">৳{{ number_format((float) $order->subtotal, 2) }}</span></div>
                <div class="flex justify-between"><span>Shipping</span><span class="font-bold text-stone-900">{{ (float) $order->shipping_cost > 0 ? '৳' . number_format((float) $order->shipping_cost, 2) : 'FREE' }}</span></div>
                <div class="flex justify-between text-base font-bold text-stone-900 pt-2 border-t border-stone-200"><span>Total</span><span>৳{{ number_format((float) $order->total, 2) }}</span></div>
            </div>

            <div class="bg-stone-50 border border-stone-100 p-4 text-xs text-stone-700 space-y-1">
                <p class="font-bold uppercase tracking-wider text-[10px] text-stone-500 mb-2">Delivery Details</p>
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Address:</strong> {{ $order->customer_address }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
