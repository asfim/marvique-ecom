<?php

/**
 * Checkout Backend Integration Hooks (from App\Livewire\Frontend\Checkout)
 *
 * Add these calls inside your Checkout controller / Livewire component so:
 *  1. Browser UID is initialized for BizMation failed -> confirmed order matching
 *  2. BD phone numbers (+880, spaces, Bangla digits) are normalized before validation
 *  3. UTM parameters captured by TrackUtmTags middleware are saved on the Order
 *  4. Confirmed orders are pushed to BizMation Create Order API
 */

use App\Services\BizmationService;

// 1. In Checkout mount() / index():
BizmationService::getBrowserUid();

// 2. Before validating phone in placeOrder() / store():
$normalizedPhone = BizmationService::normalizePhone11($phone);
if ($normalizedPhone) {
    $phone = $normalizedPhone;
}

// 3. When creating the Order record, include UTM columns from session:
$orderData = [
    // ... your existing order fields ...
    'utm_source'   => session('utm_source'),
    'utm_medium'   => session('utm_medium'),
    'utm_campaign' => session('utm_campaign'),
    'utm_content'  => session('utm_content'),
];

// Clear session UTM values after saving the order:
session()->forget(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content']);

// 4. Immediately after creating the Order & OrderItems, sync to BizMation:
// Expected $cartItems structure:
// [
//     [
//         'name'       => 'Product Name',
//         'price'      => 1450,
//         'quantity'   => 1,
//         'attributes' => ['Size' => 'L', 'Color' => 'Black'], // optional
//     ],
// ]
BizmationService::sendCreateOrder($order, $cartItems, url('/checkout'));
