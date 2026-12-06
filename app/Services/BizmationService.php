<?php

namespace App\Services;

use App\Models\MarketingSetting;
use App\Models\Order;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BizmationService
{
    public static function getBrowserUid(?string $overrideUid = null): string
    {
        $request = request();
        $hasSession = $request->hasSession() && $request->session()->isStarted();

        if (! empty($overrideUid)) {
            if ($hasSession) {
                session(['bizmation_uid' => $overrideUid]);
            }

            return $overrideUid;
        }

        $uid = ($hasSession ? session('bizmation_uid') : null) ?? $request->cookie('_biz_uid');

        if (! $uid) {
            $uid = 'biz-'.Str::uuid()->toString();
            if ($hasSession) {
                session(['bizmation_uid' => $uid]);
            }
            Cookie::queue('_biz_uid', $uid, 60 * 24 * 30);
        }

        return (string) $uid;
    }

    public static function resetBrowserUid(): void
    {
        $newUid = 'biz-'.Str::uuid()->toString();
        $request = request();
        if ($request->hasSession() && $request->session()->isStarted()) {
            session(['bizmation_uid' => $newUid]);
        }
        Cookie::queue('_biz_uid', $newUid, 60 * 24 * 30);
    }

    /**
     * Normalize BD phone numbers (+880, spaces, hyphens, Bangla digits) to 11-digit 01XXXXXXXXX.
     */
    public static function normalizePhone11(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $banglaDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $phone = str_replace($banglaDigits, $englishDigits, $phone);

        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($digits, '008801') && strlen($digits) === 15) {
            $digits = substr($digits, 4);
        } elseif (str_starts_with($digits, '88001') && strlen($digits) === 14) {
            $digits = substr($digits, 3);
        } elseif (str_starts_with($digits, '8801') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '1') && strlen($digits) === 10) {
            $digits = '0'.$digits;
        }

        if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return $digits;
        }

        return null;
    }

    /**
     * Format product attributes into BizMation string format ("Color::Black,, Size::L,,").
     *
     * @param  array<string, mixed>  $item
     */
    public static function formatAttributes(array $item): string
    {
        $attrs = $item['attributes'] ?? $item['variants'] ?? null;
        if (empty($attrs) || ! is_array($attrs)) {
            return '';
        }

        $parts = [];
        foreach ($attrs as $key => $val) {
            if ($val !== null && $val !== '') {
                $parts[] = ucfirst((string) $key).'::'.$val.',,';
            }
        }

        return implode(' ', $parts);
    }

    /**
     * Push Failed / Incomplete Order to BizMation CRM.
     *
     * @param  array<string, mixed>  $customerData
     * @param  array<int, array<string, mixed>>  $cartItems
     * @return array<string, mixed>
     */
    public static function sendFailedOrder(array $customerData, array $cartItems, float $shippingCharge = 60): array
    {
        $settings = MarketingSetting::current();

        if (! $settings->is_bizmation_enabled || empty($settings->bizmation_token) || empty($settings->bizmation_inventory_id)) {
            return ['success' => false, 'message' => 'BizMation is disabled or credentials missing.'];
        }

        $mobile = self::normalizePhone11($customerData['phone'] ?? '');
        if (! $mobile) {
            return ['success' => false, 'message' => 'Invalid 11-digit BD mobile number.'];
        }

        if (empty($cartItems)) {
            return ['success' => false, 'message' => 'Cart is empty.'];
        }

        $productDatas = [];
        foreach ($cartItems as $item) {
            $entry = [
                'type' => 'Title',
                'product_title' => (string) ($item['name'] ?? $item['product_name'] ?? 'Product'),
                'selling_price' => (float) ($item['price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
            ];

            $attrStr = self::formatAttributes($item);
            if (! empty($attrStr)) {
                $entry['attributes'] = $attrStr;
            }

            $productDatas[] = $entry;
        }

        $name = trim((string) ($customerData['name'] ?? ''));
        $address = trim((string) ($customerData['address'] ?? ''));
        $city = trim((string) ($customerData['city'] ?? 'Dhaka'));

        $payload = [
            'uid' => self::getBrowserUid($customerData['uid'] ?? null),
            'inventory_id' => (int) $settings->bizmation_inventory_id,
            'shipping_name' => $name !== '' ? $name : 'Guest Customer',
            'shipping_mobile_number' => $mobile,
            'shipping_address' => $address !== '' ? ($address.', '.$city) : $city,
            'shipping_charge' => (float) $shippingCharge,
            'product_datas' => $productDatas,
            'user_ip' => request()->ip() === '::1' ? '127.0.0.1' : request()->ip(),
            'user_agent' => (string) request()->userAgent(),
        ];

        return self::postToBizmation('https://api.bizmation.io/api/orders/custom-ft', $settings->bizmation_token, $payload, 'FailedOrder');
    }

    /**
     * Push confirmed Order to BizMation CRM.
     *
     * @param  array<int, array<string, mixed>>  $cartItems
     * @return array<string, mixed>
     */
    public static function sendCreateOrder(Order $order, array $cartItems, ?string $sourceUrl = null): array
    {
        $settings = MarketingSetting::current();

        if (! $settings->is_bizmation_enabled || empty($settings->bizmation_token) || empty($settings->bizmation_inventory_id)) {
            return ['success' => false, 'message' => 'BizMation is disabled or credentials missing.'];
        }

        $mobile = self::normalizePhone11($order->customer_phone) ?? preg_replace('/[^0-9]/', '', (string) $order->customer_phone);

        $orderItems = [];
        foreach ($cartItems as $item) {
            $entry = [
                'type' => 'Title',
                'product_title' => (string) ($item['name'] ?? $item['product_name'] ?? 'Product'),
                'price' => (float) ($item['price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
            ];

            $attrStr = self::formatAttributes($item);
            if (! empty($attrStr)) {
                $entry['attributes'] = $attrStr;
            }

            $orderItems[] = $entry;
        }

        $cityLabel = $order->shipping_method === 'inside_dhaka' ? 'Dhaka' : 'Outside Dhaka';
        $fullAddress = trim((string) $order->customer_address.', '.$cityLabel, ', ');

        $payload = [
            'uu_id' => self::getBrowserUid(),
            'name' => (string) $order->customer_name,
            'address' => $fullAddress,
            'mobile_number' => (string) $mobile,
            'inventory_id' => (int) $settings->bizmation_inventory_id,
            'delivery_charge' => (float) ($order->shipping_cost ?? 0),
            'discount' => (float) ($order->discount_amount ?? 0),
            'check_duplicate_order' => $settings->bizmation_check_duplicate ?: 'No',
            'user_ip' => request()->ip() === '::1' ? '127.0.0.1' : request()->ip(),
            'user_agent' => (string) request()->userAgent(),
            'note' => (string) ($order->order_notes ?? ''),
            'url' => $sourceUrl ?: url('/checkout'),
            'order_items' => $orderItems,
        ];

        $response = self::postToBizmation('https://api.bizmation.io/api/orders/store', $settings->bizmation_token, $payload, 'CreateOrder');

        self::resetBrowserUid();

        return $response;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected static function postToBizmation(string $endpoint, string $token, array $payload, string $type): array
    {
        try {
            $http = Http::withToken(trim($token))
                ->acceptJson()
                ->asJson()
                ->timeout(8)
                ->connectTimeout(4);

            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($endpoint, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'response' => $response->json(),
                ];
            }

            Log::warning("BizMation {$type} Error: ".$response->body(), ['payload' => $payload]);

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => $response->json('message') ?? 'BizMation API rejected the request.',
                'details' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error("BizMation {$type} Exception: ".$e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
