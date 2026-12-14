@extends('layouts.app')

@section('title', 'Shopping Bag')

@section('content')
<div id="cart-page-root" class="bg-[#FAF9F6] min-h-screen font-sans py-12 md:py-16">

    <!-- Top Breadcrumb -->
    <div class="container mx-auto px-4 md:px-8 mb-8">
        <nav class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400">
            <a href="{{ route('home') }}" class="hover:text-rose-600 transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900">Shopping Bag</span>
        </nav>
    </div>

    <div class="container mx-auto px-4 md:px-8">
        <h1 class="text-3xl md:text-4xl font-serif text-stone-900 mb-8 md:mb-12">Your Shopping Bag</h1>

        <!-- FILLED CART VIEW -->
        <div id="cart-filled-view" class="hidden flex flex-col lg:flex-row gap-10 lg:gap-16">

            <!-- Left: Cart Items List -->
            <div class="w-full lg:w-2/3">
                <div id="cart-items-list" class="bg-white border border-stone-200 divide-y divide-stone-100 shadow-sm"></div>

                <!-- Continue Shopping Link -->
                <div class="mt-8">
                    <a href="{{ route('shop') }}" class="inline-flex items-center text-xs font-bold uppercase tracking-[0.15em] text-stone-900 hover:text-rose-600 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Right: Order Summary Sidebar -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white border border-stone-200 p-6 md:p-8 shadow-sm sticky top-24">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-6 border-b border-stone-100 pb-4">Order Summary</h3>

                    <div class="space-y-4 mb-6 text-xs">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span id="cart-subtotal" class="font-bold text-stone-900">৳0</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Estimated Shipping</span>
                            <span class="text-stone-500 font-medium">Calculated at checkout</span>
                        </div>
                    </div>

                    <div class="border-t border-stone-100 pt-4 mb-8">
                        <div class="flex justify-between items-center text-sm md:text-base">
                            <span class="font-serif text-stone-900">Total</span>
                            <span id="cart-total" class="font-bold text-stone-900 text-lg">৳0</span>
                        </div>
                        <p id="cart-restricted-note" class="hidden mt-3 text-xs font-bold text-rose-600"></p>
                    </div>

                    <a href="{{ route('checkout') }}" class="block w-full bg-stone-900 text-white text-center py-4 font-bold uppercase tracking-[0.2em] text-xs hover:bg-rose-900 transition shadow-sm">
                        Proceed to Checkout
                    </a>

                    <div class="mt-6 pt-6 border-t border-stone-100 space-y-2 text-[10px] text-stone-400 uppercase tracking-widest text-center">
                        <p>🔒 Secure Checkout Guaranteed</p>
                        <p>🚚 Fast Delivery Across Bangladesh</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- EMPTY CART STATE -->
        <div id="cart-empty-view" class="bg-white border border-stone-200 py-24 px-4 text-center max-w-xl mx-auto shadow-sm">
            <div class="w-16 h-16 bg-stone-50 rounded-full flex items-center justify-center mx-auto mb-4 text-stone-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <h2 class="text-2xl font-serif text-stone-900 mb-2">Your shopping bag is empty</h2>
            <p class="text-stone-500 text-xs mb-8 font-light">Explore our collection and discover something elegant for yourself.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-stone-900 text-white px-10 py-4 text-xs font-bold uppercase tracking-[0.2em] hover:bg-rose-900 transition">
                Start Shopping
            </a>
        </div>

    </div>
</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'cart',
        pvEventId: @json('pv_cart_' . uniqid() . '_' . time()),
        vcEventId: @json('vcart_' . uniqid() . '_' . time())
    };
</script>
@endpush
