<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\BizmationService;
use App\Services\MetaCapiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketingTrackingController extends Controller
{
    public function trackMetaCapi(Request $request): JsonResponse
    {
        $result = MetaCapiService::sendEvent(
            eventName: (string) $request->input('event_name', 'PageView'),
            customData: (array) $request->input('custom_data', []),
            eventId: $request->input('event_id'),
            customerData: (array) $request->input('customer_data', []),
            sourceUrl: $request->input('source_url'),
            fbp: $request->input('fbp'),
            fbc: $request->input('fbc')
        );

        return response()->json($result);
    }

    public function trackBizmationFailedOrder(Request $request): JsonResponse
    {
        $cartItems = (array) $request->input('items', []);
        $shippingCharge = (float) $request->input('shipping_charge', 60);

        $result = BizmationService::sendFailedOrder(
            customerData: [
                'uid' => $request->input('uid'),
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'city' => $request->input('city', 'Dhaka'),
                'address' => $request->input('address'),
            ],
            cartItems: $cartItems,
            shippingCharge: $shippingCharge
        );

        return response()->json($result);
    }
}
