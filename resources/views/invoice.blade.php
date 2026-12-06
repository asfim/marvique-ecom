@extends('layouts.app')

@section('title', 'Order Confirmed — ' . $order->invoice_no)

@section('content')
<div id="order-success-root" class="container mx-auto px-4 py-6 md:py-10 max-w-2xl">

    <div class="bg-white p-5 md:p-7 rounded-2xl shadow-sm border border-gray-100 text-center">

        <!-- Success Icon -->
        <div class="w-14 h-14 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <span class="text-[10px] font-bold text-green-600 uppercase tracking-widest bg-green-50 px-2.5 py-0.5 rounded-full">Order Confirmed</span>
        <h1 class="text-2xl md:text-3xl font-black text-gray-900 mt-2 mb-1">Thank You For Your Order!</h1>
        <p class="text-xs md:text-sm text-gray-500 mb-5">We have received your order and will begin processing it right away.</p>

        <!-- Order Meta Box -->
        <div class="bg-gray-50 rounded-xl p-4 mb-5 text-left border border-gray-100 flex flex-col sm:flex-row justify-between gap-3">
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase">Order Number</p>
                <p id="os-order-number" class="text-sm md:text-base font-black text-gray-900">{{ $order->invoice_no }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase">Payment Method</p>
                <p id="os-payment-method" class="text-sm md:text-base font-bold text-gray-900 uppercase">{{ $order->payment_method }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 font-bold uppercase">Total Amount</p>
                <p id="os-total-amount" class="text-sm md:text-base font-black text-blue-600">৳{{ number_format((float) $order->total, 2) }}</p>
            </div>
        </div>

        <!-- Items Summary -->
        <div class="text-left mb-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 mb-2.5 border-b pb-1.5">Ordered Items</h3>
            <div id="os-items-list" class="space-y-2">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center text-xs md:text-sm">
                        <span class="text-gray-700 font-medium">
                            {{ $item->product_name }}
                            @if(is_array($item->variants) && count($item->variants))
                                <span class="text-gray-400 text-[11px]">
                                    ({{ collect($item->variants)->map(fn ($v, $k) => $k . ': ' . $v)->implode(', ') }})
                                </span>
                            @endif
                            <span class="text-gray-400">× {{ $item->quantity }}</span>
                        </span>
                        <span class="font-bold text-gray-900">৳{{ number_format((float) $item->line_total, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="font-semibold text-gray-900">৳{{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                @if((float) $order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700">
                        <span>Discount ({{ $order->coupon_code }})</span>
                        <span class="font-semibold">-৳{{ number_format((float) $order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span>Shipping ({{ $order->shipping_method === 'inside_dhaka' ? 'Inside Dhaka' : 'Outside Dhaka' }})</span>
                    <span class="font-semibold text-gray-900">
                        {{ (float) $order->shipping_cost > 0 ? '৳' . number_format((float) $order->shipping_cost, 2) : 'FREE' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-blue-50/50 rounded-xl p-4 text-left mb-5 border border-blue-100/50 text-xs md:text-sm space-y-0.5">
            <h4 class="font-bold text-blue-900 mb-1">Shipping Details</h4>
            <p class="text-gray-700"><span class="font-semibold">Name:</span> <span id="os-customer-name">{{ $order->customer_name }}</span></p>
            <p class="text-gray-700"><span class="font-semibold">Phone:</span> <span id="os-customer-phone">{{ $order->customer_phone }}</span></p>
            <p class="text-gray-700"><span class="font-semibold">Address:</span> <span id="os-customer-address">{{ $order->customer_address }}</span></p>
            @if(!empty($order->order_notes))
                <p class="text-gray-700"><span class="font-semibold">Notes:</span> {{ $order->order_notes }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="inline-block bg-gray-900 hover:bg-black text-white text-xs md:text-sm font-bold px-6 py-3 rounded-xl shadow transition">
                Continue Shopping
            </a>
            <button type="button" onclick="window.print()" class="inline-block bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 text-xs md:text-sm font-bold px-6 py-3 rounded-xl transition">
                Print Receipt
            </button>
        </div>
    </div>

</div>
@endsection

@push('tracking')
@php
    $rawName = trim((string) ($order->customer_name ?? ''));
    $nameParts = preg_split('/\s+/', strtolower($rawName), 2);
    $firstName = $nameParts[0] ?? '';
    $lastName = $nameParts[1] ?? '';
    $rawPhone = trim((string) ($order->customer_phone ?? ''));
    $normalizedPhone = \App\Services\MetaCapiService::normalizeBdPhone($rawPhone) ?? $rawPhone;
    $customerEmail = strtolower(trim((string) (auth()->user()?->email ?? '')));
    $customerCity = $order->shipping_method === 'inside_dhaka' ? 'dhaka' : 'outside dhaka';
    $externalId = auth()->check() ? 'user_' . auth()->id() : ('guest_' . ($normalizedPhone ?: $order->invoice_no));

    \App\Services\MetaCapiService::rememberGuestCustomer([
        'name' => $rawName,
        'phone' => $normalizedPhone,
        'email' => $customerEmail,
        'city' => $customerCity,
    ]);

    $metaContentIds = [];
    $metaContents = [];
    $dlItems = [];
    $productNames = [];
    $totalQty = 0;

    foreach ($order->items as $item) {
        $itemId = (string) ($item->product_id ?? $item->id);
        $itemQty = max(1, (int) ($item->quantity ?? 1));
        $unitPrice = (float) ($item->price ?? 0);
        $itemName = (string) ($item->product_name ?? 'Product');

        $metaContentIds[] = $itemId;
        $productNames[] = $itemName;
        $metaContents[] = [
            'id' => $itemId,
            'quantity' => $itemQty,
            'item_price' => round($unitPrice, 2),
        ];
        $dlItems[] = [
            'item_id' => $itemId,
            'item_name' => $itemName,
            'price' => round($unitPrice, 2),
            'quantity' => $itemQty,
        ];
        $totalQty += $itemQty;
    }

    $metaContentIds = array_values(array_unique($metaContentIds));
@endphp
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'order_success',
        pvEventId: @json('pv_ty_' . $order->invoice_no . '_' . time()),
        purchaseEventId: @json('pur_' . $order->invoice_no),
        customerInfo: {
            name: @json($rawName),
            fn: @json($firstName),
            ln: @json($lastName),
            phone: @json($normalizedPhone),
            email: @json($customerEmail),
            city: @json($customerCity),
            address: @json((string) ($order->customer_address ?? '')),
            country: 'bd',
            external_id: @json($externalId)
        },
        orderData: {
            orderNumber: @json((string) $order->invoice_no),
            value: Number({{ (float) $order->total }}),
            shipping: Number({{ (float) $order->shipping_cost }}),
            currency: 'BDT',
            contentName: @json(implode(', ', $productNames)),
            contentIds: @json($metaContentIds),
            contents: @json($metaContents),
            dlItems: @json($dlItems),
            numItems: Number({{ $totalQty }}),
            paymentMethod: @json((string) ($order->payment_method ?? 'cod'))
        }
    };
</script>
@endpush
