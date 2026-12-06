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
    /**
     * ব্রাউজারের ইউনিক আইডি (uid / uu_id) জেনারেট ও রিড করা
     */
    public static function getBrowserUid(?string $overrideUid = null): string
    {
        if (!empty($overrideUid)) {
            session(['bizmation_uid' => $overrideUid]);
            return $overrideUid;
        }

        $uid = session('bizmation_uid') ?? request()->cookie('_biz_uid');

        if (!$uid) {
            $uid = 'biz-' . Str::uuid()->toString();
            session(['bizmation_uid' => $uid]);
            Cookie::queue('_biz_uid', $uid, 60 * 24 * 30);
        }

        return $uid;
    }

    /**
     * অর্ডার সফল হওয়ার পর নতুন অর্ডারের জন্য UID রিসেট করা
     */
    public static function resetBrowserUid(): void
    {
        $newUid = 'biz-' . Str::uuid()->toString();
        session(['bizmation_uid' => $newUid]);
        Cookie::queue('_biz_uid', $newUid, 60 * 24 * 30);
    }

    /**
     * BizMation-এর জন্য ১১ ডিজিটের (01XXXXXXXXX) ফোন নাম্বার নরমালাইজেশন
     */
   /**
     * BizMation-এর জন্য ১১ ডিজিটের (01XXXXXXXXX) ফোন নাম্বার নরমালাইজেশন
     * হ্যান্ডেল করবে: +880 17..., 880-17..., +880017..., ০১৭১১... (বাংলা), স্পেস ও হাইফেন
     */
    public static function normalizePhone11(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // ১. বাংলা সংখ্যা (০-৯) থাকলে ইংরেজি (0-9) করা
        $banglaDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $phone = str_replace($banglaDigits, $englishDigits, $phone);

        // ২. স্পেস, +, -, (, ) সহ যেকোনো ক্যারেক্টার মুছে শুধু সংখ্যা রাখা
        $digits = preg_replace('/[^0-9]/', '', $phone);

        // ৩. যদি 008801... (১৫ ডিজিট) থাকে
        if (str_starts_with($digits, '008801') && strlen($digits) === 15) {
            $digits = substr($digits, 4);
        }
        // ৪. যদি ভুলে +880 এর পর আবার 017... (88001... = ১৪ ডিজিট) টাইপ করে
        elseif (str_starts_with($digits, '88001') && strlen($digits) === 14) {
            $digits = substr($digits, 3);
        }
        // ৫. যদি +8801... বা 8801... (১৩ ডিজিট) দেয়
        elseif (str_starts_with($digits, '8801') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }
        // ৬. যদি শুধু 17... (১০ ডিজিট) দেয়
        elseif (str_starts_with($digits, '1') && strlen($digits) === 10) {
            $digits = '0' . $digits;
        }

        // ৭. ফাইনাল চেক: ১১ ডিজিট এবং 013-019 দিয়ে শুরু কি না
        if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return $digits;
        }

        return null;
    }

    /**
     * প্রোডাক্টের সাইজ/কালার অ্যাট্রিবিউট BizMation ফরম্যাটে ("Color::Black,, Size::L,,") রূপান্তর
     */
    public static function formatAttributes(array $item): string
    {
        if (empty($item['attributes']) || !is_array($item['attributes'])) {
            return '';
        }

        $parts = [];
        foreach ($item['attributes'] as $key => $val) {
            if ($val !== null && $val !== '') {
                $parts[] = ucfirst((string) $key) . '::' . $val . ',,';
            }
        }

        return implode(' ', $parts);
    }

    /**
     * ১. Failed / Incomplete Order API (https://api.bizmation.io/api/orders/custom-ft)
     */
    public static function sendFailedOrder(array $customerData, array $cartItems, float $shippingCharge = 60): array
    {
        $settings = MarketingSetting::current();

        if (!$settings->is_bizmation_enabled || empty($settings->bizmation_token) || empty($settings->bizmation_inventory_id)) {
            return ['success' => false, 'message' => 'BizMation is disabled or credentials missing.'];
        }

        $mobile = self::normalizePhone11($customerData['phone'] ?? '');
        if (!$mobile) {
            return ['success' => false, 'message' => 'Invalid 11-digit BD mobile number.'];
        }

        if (empty($cartItems)) {
            return ['success' => false, 'message' => 'Cart is empty.'];
        }

        $productDatas = [];
        foreach ($cartItems as $item) {
            $entry = [
                'type'          => 'Title',
                'product_title' => (string) ($item['name'] ?? 'Product'),
                'selling_price' => (float) ($item['price'] ?? 0),
                'quantity'      => (int) ($item['quantity'] ?? 1),
            ];

            $attrStr = self::formatAttributes($item);
            if (!empty($attrStr)) {
                $entry['attributes'] = $attrStr;
            }

            $productDatas[] = $entry;
        }

        $name = trim($customerData['name'] ?? '');
        $address = trim($customerData['address'] ?? '');
        $city = trim($customerData['city'] ?? 'Dhaka');

        $payload = [
            'uid'                    => self::getBrowserUid($customerData['uid'] ?? null),
            'inventory_id'           => (int) $settings->bizmation_inventory_id,
            'shipping_name'          => $name !== '' ? $name : 'Guest Customer',
            'shipping_mobile_number' => $mobile,
            'shipping_address'       => $address !== '' ? ($address . ', ' . $city) : $city,
            'shipping_charge'        => (float) $shippingCharge,
            'product_datas'          => $productDatas,
            'user_ip'                => request()->ip() === '::1' ? '127.0.0.1' : request()->ip(),
            'user_agent'             => request()->userAgent(),
        ];

        return self::postToBizmation('https://api.bizmation.io/api/orders/custom-ft', $settings->bizmation_token, $payload, 'FailedOrder');
    }

    /**
     * ২. Create Order API (https://api.bizmation.io/api/orders/store)
     */
    public static function sendCreateOrder(Order $order, array $cartItems, ?string $sourceUrl = null): array
    {
        $settings = MarketingSetting::current();

        if (!$settings->is_bizmation_enabled || empty($settings->bizmation_token) || empty($settings->bizmation_inventory_id)) {
            return ['success' => false, 'message' => 'BizMation is disabled or credentials missing.'];
        }

        $mobile = self::normalizePhone11($order->customer_phone) ?? preg_replace('/[^0-9]/', '', $order->customer_phone);

        $orderItems = [];
        foreach ($cartItems as $item) {
            $entry = [
                'type'          => 'Title',
                'product_title' => (string) ($item['name'] ?? 'Product'),
                'price'         => (float) ($item['price'] ?? 0),
                'quantity'      => (int) ($item['quantity'] ?? 1),
            ];

            $attrStr = self::formatAttributes($item);
            if (!empty($attrStr)) {
                $entry['attributes'] = $attrStr;
            }

            $orderItems[] = $entry;
        }

        $fullAddress = trim($order->shipping_address . ($order->city ? ', ' . $order->city : ''));

        $payload = [
            'uu_id'                 => self::getBrowserUid(),
            'name'                  => (string) $order->customer_name,
            'address'               => $fullAddress,
            'mobile_number'         => (string) $mobile,
            'inventory_id'          => (int) $settings->bizmation_inventory_id,
            'delivery_charge'       => (float) ($order->shipping_charge ?? 0),
            'discount'              => (float) ($order->discount ?? 0),
            'check_duplicate_order' => $settings->bizmation_check_duplicate ?: 'No',
            'user_ip'               => request()->ip() === '::1' ? '127.0.0.1' : request()->ip(),
            'user_agent'            => (string) request()->userAgent(),
            'note'                  => (string) ($order->order_notes ?? ''),
            'url'                   => $sourceUrl ?: url('/checkout'),
            'order_items'           => $orderItems,
        ];

        $response = self::postToBizmation('https://api.bizmation.io/api/orders/store', $settings->bizmation_token, $payload, 'CreateOrder');

        // অর্ডার চলে গেলে নতুন ব্রাউজার UID সেট করা
        self::resetBrowserUid();

        return $response;
    }

    /**
     * কমন HTTP POST রিকোয়েস্ট হ্যান্ডলার
     */
    protected static function postToBizmation(string $endpoint, string $token, array $payload, string $type): array
    {
        try {
            $http = Http::withToken(trim($token))
                ->acceptJson()
                ->asJson()
                ->timeout(8);

            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($endpoint, $payload);

            if ($response->successful()) {
                return [
                    'success'  => true,
                    'response' => $response->json(),
                ];
            }

            Log::warning("BizMation {$type} Error: " . $response->body(), ['payload' => $payload]);
            return [
                'success' => false,
                'status'  => $response->status(),
                'message' => $response->json('message') ?? 'BizMation API rejected the request.',
                'details' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error("BizMation {$type} Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}