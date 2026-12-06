<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Marketing Settings, Meta CAPI & BizMation Routes
|--------------------------------------------------------------------------
| Copy these routes into your target project's routes/web.php file.
*/

// 1. Admin Panel Routes (adjust middleware/prefix to match your project)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/marketing-settings', \App\Livewire\Admin\Marketing\MarketingSettings::class)
            ->name('marketing.settings');

        Route::get('/marketing-data', \App\Livewire\Admin\MarketingData::class)
            ->name('marketing-data');
    });

// 2. Real-time AJAX Endpoint for Meta Server-Side (CAPI) Tracking
// Session middleware is excluded so concurrent CAPI calls never overwrite cart sessions.
Route::post('/meta-capi/track', function (Request $request) {
    $result = \App\Services\MetaCapiService::sendEvent(
        eventName: $request->input('event_name', 'PageView'),
        customData: $request->input('custom_data', []),
        eventId: $request->input('event_id'),
        customerData: $request->input('customer_data', []),
        sourceUrl: $request->input('source_url'),
        fbp: $request->input('fbp'),
        fbc: $request->input('fbc')
    );

    return response()->json($result);
})->withoutMiddleware([
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
])->name('meta.capi.track');

// 3. Real-time AJAX Endpoint for BizMation Failed / Incomplete Order Tracking
// Replace CartService::getCartItems() with your project's cart helper if different.
Route::post('/bizmation/failed-order', function (Request $request) {
    $cartItems = \App\Services\CartService::getCartItems();
    $shippingCharge = (float) $request->input('shipping_charge', 60);

    $result = \App\Services\BizmationService::sendFailedOrder(
        customerData: [
            'uid'     => $request->input('uid'),
            'name'    => $request->input('name'),
            'phone'   => $request->input('phone'),
            'city'    => $request->input('city', 'Dhaka'),
            'address' => $request->input('address'),
        ],
        cartItems: $cartItems,
        shippingCharge: $shippingCharge
    );

    return response()->json($result);
})->name('bizmation.failed.order');
