@extends('layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen font-sans py-12 md:py-16">

    <!-- Top Breadcrumb -->
    <div class="container mx-auto px-4 md:px-8 mb-8">
        <nav class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400">
            <a href="{{ route('cart') }}" class="hover:text-rose-600 transition">Shopping Bag</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900">Secure Checkout</span>
        </nav>
    </div>

    <div class="container mx-auto px-4 md:px-8">
        <div class="mb-10 text-center">
            <h1 class="text-3xl md:text-4xl font-serif text-stone-900 mb-2">Secure Checkout</h1>
            <p class="text-xs text-stone-500 font-light tracking-wide">Please fill in your delivery details to complete the order.</p>
        </div>

        <!-- Global Error Alert -->
        <div id="checkout-global-error" class="hidden max-w-6xl mx-auto mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-xs font-bold"></div>

        <!-- CHECKOUT FORM -->
        <form id="checkout-form" method="POST" action="{{ route('order.store') }}" novalidate>
            @csrf
            <div class="flex flex-col lg:flex-row gap-8 max-w-6xl mx-auto">

                <!-- Left Side: Billing & Shipping Details -->
                <div class="w-full lg:w-3/5 space-y-6">

                    <!-- Contact Info -->
                    <div class="bg-white p-6 md:p-8 rounded-sm shadow-sm border border-stone-200">
                        <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-6 border-b border-stone-100 pb-3">Delivery Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div class="checkout-field-group">
                                <label for="chk_guest_name" class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-2">Full Name *</label>
                                <input
                                    type="text"
                                    id="chk_guest_name"
                                    name="customer_name"
                                    value="{{ auth()->user()?->name ?? '' }}"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-none px-4 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-900 placeholder-stone-400"
                                    placeholder="e.g. Md Abdullah"
                                >
                                <span id="err-name" class="hidden checkout-error-msg text-rose-600 text-[10px] font-bold mt-1 block uppercase tracking-wider"></span>
                            </div>
                            <div class="checkout-field-group">
                                <label for="chk_guest_phone" class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-2">Phone Number *</label>
                                <input
                                    type="tel"
                                    id="chk_guest_phone"
                                    name="customer_phone"
                                    class="w-full bg-stone-50 border border-stone-200 rounded-none px-4 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-900 placeholder-stone-400"
                                    placeholder="017XXXXXXXX"
                                >
                                <span id="err-phone" class="hidden checkout-error-msg text-rose-600 text-[10px] font-bold mt-1 block uppercase tracking-wider"></span>
                            </div>
                        </div>

                        <div class="mb-4 checkout-field-group">
                            <label for="chk_guest_city" class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-2">City / District *</label>
                            <select
                                id="chk_guest_city"
                                name="city"
                                class="w-full bg-stone-50 border border-stone-200 rounded-none px-4 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-900 cursor-pointer"
                            >
                                <option value="Dhaka">Inside Dhaka (৳60 / Free if eligible)</option>
                                <option value="Outside Dhaka">Outside Dhaka (৳120 / Free if eligible)</option>
                            </select>
                        </div>

                        <div class="mb-4 checkout-field-group">
                            <label for="chk_guest_address" class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-2">Complete Address *</label>
                            <textarea
                                id="chk_guest_address"
                                name="customer_address"
                                rows="3"
                                class="w-full bg-stone-50 border border-stone-200 rounded-none px-4 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-900 placeholder-stone-400"
                                placeholder="House number, Street, Area..."
                            ></textarea>
                            <span id="err-address" class="hidden checkout-error-msg text-rose-600 text-[10px] font-bold mt-1 block uppercase tracking-wider"></span>
                        </div>

                        <div class="checkout-field-group">
                            <label for="chk_order_notes" class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-2">Order Notes (Optional)</label>
                            <textarea id="chk_order_notes" name="order_notes" rows="2" class="w-full bg-stone-50 border border-stone-200 rounded-none px-4 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-900 placeholder-stone-400" placeholder="Special instructions for delivery..."></textarea>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white p-6 md:p-8 rounded-sm shadow-sm border border-stone-200 checkout-field-group">
                        <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-4 border-b border-stone-100 pb-3">Payment Method</h3>

                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-stone-900 bg-stone-50 cursor-pointer">
                                <input type="radio" name="payment_method" value="cod" checked class="form-radio h-4 w-4 text-stone-900 focus:ring-rose-200">
                                <div class="ml-4">
                                    <span class="block text-xs font-bold uppercase tracking-widest text-stone-900">Cash on Delivery (COD)</span>
                                    <span class="block text-[10px] text-stone-500 mt-0.5">Pay with cash upon delivery.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Order Summary -->
                <div class="w-full lg:w-2/5">
                    <div class="bg-white p-6 md:p-8 rounded-sm shadow-sm border border-stone-200 sticky top-24">
                        <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-6 border-b border-stone-100 pb-3">Order Summary</h3>

                        <div id="checkout-free-shipping-banner" class="hidden mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 py-2 text-[10px] font-bold uppercase tracking-widest flex items-center justify-center">
                            🎉 You unlocked Free Delivery on this order!
                        </div>

                        <!-- Restricted (recently ordered) items notice -->
                        <div id="checkout-restricted-notice" class="hidden mq-order-lock-notice mb-4 px-3 py-2 font-bold" role="status" aria-live="polite"></div>

                        <!-- Cart Items -->
                        <div id="checkout-items-list" class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scroll divide-y divide-stone-100"></div>

                        <!-- Coupon Code -->
                        <div class="border-t border-stone-100 pt-4 mb-4">
                            <div class="flex gap-2">
                                <input
                                    type="text"
                                    id="checkout-coupon-input"
                                    placeholder="Promo / Coupon Code"
                                    class="flex-1 bg-stone-50 border border-stone-200 px-3 py-2 text-xs text-stone-900 placeholder-stone-400 focus:border-stone-900 focus:ring-0"
                                >
                                <button
                                    type="button"
                                    id="checkout-apply-coupon"
                                    class="bg-stone-900 text-white px-4 py-2 text-[10px] font-bold uppercase tracking-widest hover:bg-rose-900 transition"
                                >
                                    Apply
                                </button>
                            </div>
                            <p id="checkout-coupon-msg" class="hidden text-[10px] font-bold mt-1.5"></p>
                        </div>

                        <!-- Totals -->
                        <div class="border-t border-stone-100 pt-4 space-y-3 mb-6 text-xs">
                            <div class="flex justify-between text-stone-600">
                                <span>Subtotal</span>
                                <span id="checkout-subtotal" class="font-bold text-stone-900">৳0</span>
                            </div>
                            <div id="checkout-discount-row" class="hidden flex justify-between text-emerald-700">
                                <span>Discount (<span id="checkout-coupon-label"></span>)</span>
                                <span id="checkout-discount" class="font-bold">-৳0</span>
                            </div>
                            <div class="flex justify-between text-stone-600">
                                <span>Shipping Charge</span>
                                <span id="checkout-shipping" class="font-bold text-emerald-600 uppercase tracking-wider">🚚 FREE</span>
                            </div>
                            <div class="flex justify-between text-base font-bold text-stone-900 border-t border-stone-200 pt-3">
                                <span class="font-serif text-lg">Total</span>
                                <span id="checkout-total">৳0</span>
                            </div>
                        </div>

                        <button type="button" id="mv-req-submit-trigger" class="mv-req-proceed-cta w-full bg-stone-900 hover:bg-rose-900 text-white font-bold py-4 text-xs uppercase tracking-[0.2em] shadow-sm transition duration-200 flex justify-center items-center">
                            <span>Complete Now (COD)</span>
                        </button>

                        <p class="text-[9px] text-center text-stone-400 mt-4 uppercase tracking-widest">By placing this order, you agree to our terms &amp; conditions.</p>
                    </div>
                </div>

            </div>
        </form>

        <!-- EMPTY BAG FALLBACK -->
        <div id="checkout-empty-state" class="hidden bg-white p-16 text-center rounded-sm shadow-sm border border-stone-200 max-w-lg mx-auto">
            <h3 class="text-2xl font-serif text-stone-900 mb-2">Your shopping bag is empty</h3>
            <p class="text-stone-500 text-xs mb-8 font-light">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-stone-900 text-white font-bold px-8 py-4 text-xs uppercase tracking-[0.2em] hover:bg-rose-900 transition">Continue Shopping</a>
        </div>

    </div>
</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'checkout',
        pvEventId: @json('pv_chk_' . uniqid() . '_' . time()),
        icEventId: @json('ic_' . uniqid() . '_' . time())
    };
</script>
@endpush
