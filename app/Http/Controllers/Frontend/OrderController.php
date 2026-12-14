<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlockedIp;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductOrderLock;
use App\Services\BizmationService;
use App\Services\BulkSmsService;
use App\Services\MetaCapiService;
use App\Services\MultiCourierFraudService;
use App\Services\ProductOrderLockService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Log;
use Raziul\Sslcommerz\Facades\Sslcommerz;

class OrderController extends Controller
{
    public function store(Request $request, ProductOrderLockService $lockService): JsonResponse|RedirectResponse
    {
        $clientIp = $request->ip();

        if (BlockedIp::isBlocked($clientIp)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your IP address has been blocked due to suspected fraudulent activity. Please contact support.',
                ], 403);
            }

            return back()->with('error', 'Your IP address has been blocked due to suspected fraudulent activity. Please contact support.');
        }

        $sms = new BulkSmsService;

        // Normalize Bangladeshi phone numbers (+880, spaces, Bangla digits -> 01XXXXXXXXX)
        $normalizedPhone = BizmationService::normalizePhone11($request->input('customer_phone'));
        if ($normalizedPhone) {
            $request->merge(['customer_phone' => $normalizedPhone]);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'order_notes' => 'nullable|string|max:1000',
            'shipping_method' => 'required|in:inside_dhaka,outside_dhaka',
            'shipping_cost' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cod,sslcommerz',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',   // may be overridden
            'coupon_code' => 'nullable|string',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.product_image' => 'nullable|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.original_price' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variants' => 'nullable|array',
        ]);

        // Product-based 6-hour duplicate order prevention (early check; re-checked under lock below)
        $productIds = collect($validated['items'])->pluck('product_id')->filter()->unique()->values()->all();
        $userId = auth()->id();
        $guestToken = $lockService->resolveGuestToken($request);

        $restrictedLocks = $lockService->activeLocksFor($productIds, $userId, $guestToken, $validated['customer_phone']);
        if ($restrictedLocks->isNotEmpty()) {
            return $this->restrictedProductsResponse($request, $lockService, $restrictedLocks);
        }

        // Apply coupon if present
        $discountAmount = 0.00;
        $couponCode = null;
        if (! empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', $validated['coupon_code'])->first();
            if ($coupon && $coupon->isValidForSubtotal($validated['subtotal'])) {
                $discountAmount = $coupon->calculateDiscount($validated['subtotal']);
                $couponCode = $coupon->code;
            }
        }

        // Calculate totals (use provided tax)
        $shippingCost = (float) $validated['shipping_cost'];
        $subtotal = (float) $validated['subtotal'];
        $tax = (float) $validated['tax'];
        $total = max(0, $subtotal - $discountAmount + $shippingCost + $tax);

        // Auto multi-courier fraud detection
        $fraudCheck = MultiCourierFraudService::check($validated['customer_phone']);
        $isFraud = $fraudCheck['is_fraud'];
        $fraudReason = $isFraud ? (! empty($fraudCheck['reasons']) ? $fraudCheck['reasons'][0] : 'Auto-detected fraud: High courier cancellations') : null;

        // Auto-block IP if fraud detected
        if ($isFraud && ! empty($clientIp)) {
            BlockedIp::firstOrCreate(
                ['ip_address' => $clientIp],
                [
                    'reason' => 'Auto-blocked: High courier cancellations ('.$validated['customer_phone'].')',
                    'blocked_by' => null,
                ]
            );
        }

        $utmSource = $validated['utm_source'] ?? session('utm_source');
        $utmMedium = $validated['utm_medium'] ?? session('utm_medium');
        $utmCampaign = $validated['utm_campaign'] ?? session('utm_campaign');
        $utmContent = $validated['utm_content'] ?? session('utm_content');

        $orderAttributes = [
            'user_id' => $userId,
            'ip_address' => $clientIp,
            'is_fraud' => $isFraud,
            'fraud_reason' => $fraudReason,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'order_notes' => $validated['order_notes'] ?? null,
            'shipping_method' => $validated['shipping_method'],
            'shipping_cost' => $validated['shipping_cost'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'coupon_code' => $couponCode,
            'discount_amount' => $discountAmount,
            'subtotal' => $validated['subtotal'],
            'tax' => $tax,
            'total' => $total,
            'utm_source' => $utmSource,
            'utm_medium' => $utmMedium,
            'utm_campaign' => $utmCampaign,
            'utm_content' => $utmContent,
        ];

        // Serialize concurrent submissions per customer, re-check locks, then create order + locks atomically
        try {
            $result = $lockService->whileHoldingCustomerLocks(
                [
                    $userId ? 'user:'.$userId : null,
                    'guest:'.$guestToken,
                    'phone:'.$validated['customer_phone'],
                ],
                function () use ($lockService, $productIds, $userId, $guestToken, $validated, $orderAttributes) {
                    $restrictedLocks = $lockService->activeLocksFor($productIds, $userId, $guestToken, $validated['customer_phone']);
                    if ($restrictedLocks->isNotEmpty()) {
                        return $restrictedLocks;
                    }

                    return DB::transaction(function () use ($lockService, $productIds, $guestToken, $validated, $orderAttributes) {
                        $order = Order::create($orderAttributes + ['invoice_no' => Order::generateInvoiceNo()]);

                        foreach ($validated['items'] as $item) {
                            OrderItem::create([
                                'order_id' => $order->id,
                                'product_id' => $item['product_id'] ?? null,
                                'product_name' => $item['product_name'],
                                'product_image' => $item['product_image'] ?? null,
                                'price' => $item['price'],
                                'original_price' => $item['original_price'] ?? $item['price'],
                                'quantity' => $item['quantity'],
                                'variants' => $item['variants'] ?? null,
                                'line_total' => $item['price'] * $item['quantity'],
                            ]);
                        }

                        $lockService->lockOrderedProducts($order, $productIds, $guestToken);

                        return $order;
                    });
                }
            );
        } catch (LockTimeoutException) {
            $message = 'Another order from you is currently being processed. Please wait a moment and try again.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 429);
            }

            return back()->withInput()->with('error', $message);
        }

        if ($result instanceof Collection) {
            return $this->restrictedProductsResponse($request, $lockService, $result);
        }

        $order = $result;

        // Clear session UTM values after saving order and remember guest for Meta CAPI EMQ
        session()->forget(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content']);
        MetaCapiService::rememberGuestCustomer([
            'name' => $order->customer_name,
            'phone' => $order->customer_phone,
            'email' => auth()->user()->email ?? null,
            'city' => $order->shipping_method === 'inside_dhaka' ? 'Dhaka' : 'Outside Dhaka',
            'address' => $order->customer_address,
        ]);

        // Sync confirmed order to BizMation CRM
        try {
            $bizItems = array_map(fn ($item) => [
                'name' => $item['product_name'],
                'price' => (float) $item['price'],
                'quantity' => (int) $item['quantity'],
                'attributes' => $item['variants'] ?? [],
            ], $validated['items']);

            BizmationService::sendCreateOrder($order, $bizItems, url('/checkout'));
        } catch (\Throwable $e) {
            Log::error('BizMation order sync error: '.$e->getMessage(), ['order_id' => $order->id]);
        }

        // Post-order actions: SMS and payment gateway
        try {
            // 1. Send SMS notification
            $message = "Dear {$order->customer_name},\n\n"
                     ."Your order has been placed successfully.\n"
                     ."Order No: {$order->invoice_no}\n"
                     .'Amount: '.number_format($order->total, 2)." Tk\n"
                     .'Thank you for shopping with us.';

            $smsResponse = $sms->send($order->customer_phone, $message);
            if (($smsResponse['response_code'] ?? null) == 1000) {
                Log::info('SMS Sent Successfully', $smsResponse);
            } else {
                Log::error('SMS Sending Failed', $smsResponse);
            }

            // 2. Handle SSLCommerz if selected
            if ($order->payment_method === 'sslcommerz') {
                try {
                    $response = Sslcommerz::setOrder((float) $order->total, $order->invoice_no, 'Online Order')
                        ->setCustomer(
                            $order->customer_name,
                            auth()->user()->email ?? 'customer@example.com',
                            $order->customer_phone,
                            $order->customer_address
                        )
                        ->setShippingInfo(count($validated['items']), $order->customer_address)
                        ->makePayment();

                    if ($response->success()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Redirecting to payment gateway...',
                            'invoice_no' => $order->invoice_no,
                            'redirect' => $response->gatewayPageURL(),
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => 'SSLCommerz payment initiation failed: '.($response->failedReason() ?? 'Unknown error'),
                    ], 400);
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'SSLCommerz integration error: '.$e->getMessage(),
                    ], 500);
                }
            }

            // 3. COD or other – return success with invoice
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'invoice_no' => $order->invoice_no,
                'redirect' => route('order.invoice', $order->invoice_no),
            ]);

        } catch (\Exception $e) {
            // Log the error and return a generic failure response
            Log::error('Order processing error: '.$e->getMessage(), ['order_id' => $order->id ?? null]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your order. Please try again later.',
            ], 500);
        }
    }

    /**
     * Reject the submission, listing only the restricted products so the storefront can exclude them
     * and let the customer confirm the remaining eligible items.
     *
     * @param  Collection<int, ProductOrderLock>  $locks
     */
    private function restrictedProductsResponse(Request $request, ProductOrderLockService $lockService, Collection $locks): JsonResponse|RedirectResponse
    {
        $restrictedProducts = $lockService->present($locks);
        $productNames = collect($restrictedProducts)->pluck('product_name')->filter()->implode(', ');
        $message = ProductOrderLockService::RESTRICTION_MESSAGE.($productNames !== '' ? ' ('.$productNames.')' : '');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'restricted_products' => $restrictedProducts,
            ], 422);
        }

        return back()->withInput()->with('error', $message);
    }

    public function invoice(string $invoiceNo): View
    {
        $order = Order::where('invoice_no', $invoiceNo)->firstOrFail();
        $order->load('items');

        return view('invoice', compact('order'));
    }
}
