@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-5xl">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 pb-4 border-b border-stone-200 gap-4">
            <div>
                <a href="{{ route('user.dashboard') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 hover:text-stone-900">← Back to Account</a>
                <h1 class="text-3xl font-serif text-stone-900 mt-1">Order History</h1>
            </div>
            <form method="GET" action="{{ route('user.orders.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice or item..." class="bg-white border border-stone-200 px-3 py-2 text-xs text-stone-900 focus:border-stone-900 focus:ring-0">
                <button type="submit" class="bg-stone-900 text-white px-4 py-2 text-[10px] font-bold uppercase tracking-widest">Search</button>
            </form>
        </div>

        <div class="bg-white border border-stone-200 shadow-sm divide-y divide-stone-100">
            @forelse($orders as $order)
                <div class="p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-stone-900">{{ $order->invoice_no }}</p>
                        <p class="text-[11px] text-stone-500 mt-1">{{ $order->created_at?->format('M d, Y h:i A') }} &middot; {{ $order->items->count() }} item(s)</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest bg-stone-100 text-stone-700">{{ $order->order_status }}</span>
                        <span class="text-sm font-bold text-stone-900">৳{{ number_format((float) $order->total, 0) }}</span>
                        <a href="{{ route('user.orders.show', $order) }}" class="text-[10px] font-bold uppercase tracking-widest text-rose-700 hover:underline">View →</a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <p class="text-sm text-stone-500 mb-4">You haven't placed any orders yet.</p>
                    <a href="{{ route('shop') }}" class="inline-block bg-stone-900 text-white px-6 py-3 text-[10px] font-bold uppercase tracking-[0.2em]">Explore Collection</a>
                </div>
            @endforelse
        </div>

        @if($orders->hasPages())
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
