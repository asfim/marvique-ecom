<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketingSetting;
use App\Services\BizmationService;
use App\Services\MetaCapiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketingSettingController extends Controller
{
    public function index(): View
    {
        $settings = MarketingSetting::current();

        return view('backend.marketing.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->persistSettings($request);

        return redirect()
            ->route('admin.marketing.settings')
            ->with('success', 'Marketing & BizMation API settings saved successfully!');
    }

    public function testMetaCapi(Request $request): RedirectResponse
    {
        if ($request->has('pixel_id')) {
            $this->persistSettings($request);
        }

        $testResult = MetaCapiService::sendEvent(
            eventName: 'Purchase',
            customData: [
                'currency' => 'BDT',
                'value' => 1250,
                'content_name' => 'Marvique Test Product',
                'content_ids' => ['TEST_SKU_101'],
                'content_type' => 'product',
            ],
            customerData: [
                'name' => 'Test Guest Customer',
                'phone' => '01711223344',
                'email' => 'guest@example.com',
                'city' => 'Dhaka',
            ]
        );

        return redirect()
            ->route('admin.marketing.settings')
            ->with('meta_test_result', $testResult);
    }

    public function testBizmation(Request $request): RedirectResponse
    {
        if ($request->has('bizmation_inventory_id')) {
            $this->persistSettings($request);
        }

        $bizTestResult = BizmationService::sendFailedOrder(
            customerData: [
                'uid' => 'test-uid-'.time(),
                'name' => 'Test BizMation Customer',
                'phone' => '01700000000',
                'city' => 'Dhaka',
                'address' => 'House 10, Road 5, Dhanmondi',
            ],
            cartItems: [
                [
                    'name' => 'Marvique Test Hoodie',
                    'price' => 1599,
                    'quantity' => 1,
                    'attributes' => ['Size' => 'L', 'Color' => 'Black'],
                ],
            ],
            shippingCharge: 60
        );

        return redirect()
            ->route('admin.marketing.settings')
            ->with('biz_test_result', $bizTestResult);
    }

    private function persistSettings(Request $request): MarketingSetting
    {
        $validated = $request->validate([
            'pixel_id' => ['nullable', 'string', 'max:100'],
            'capi_token' => ['nullable', 'string'],
            'test_event_code' => ['nullable', 'string', 'max:100'],
            'gtm_id' => ['nullable', 'string', 'max:100'],
            'bizmation_token' => ['nullable', 'string'],
            'bizmation_inventory_id' => ['nullable', 'string', 'max:100'],
            'bizmation_check_duplicate' => ['required', 'in:Yes,No'],
        ]);

        $settings = MarketingSetting::first() ?? new MarketingSetting;
        $settings->fill([
            'pixel_id' => trim((string) ($validated['pixel_id'] ?? '')),
            'capi_token' => trim((string) ($validated['capi_token'] ?? '')),
            'test_event_code' => trim((string) ($validated['test_event_code'] ?? '')),
            'gtm_id' => trim((string) ($validated['gtm_id'] ?? '')),
            'bizmation_token' => trim((string) ($validated['bizmation_token'] ?? '')),
            'bizmation_inventory_id' => trim((string) ($validated['bizmation_inventory_id'] ?? '')),
            'bizmation_check_duplicate' => $validated['bizmation_check_duplicate'],
            'is_pixel_enabled' => $request->boolean('is_pixel_enabled'),
            'is_capi_enabled' => $request->boolean('is_capi_enabled'),
            'is_datalayer_enabled' => $request->boolean('is_datalayer_enabled'),
            'is_bizmation_enabled' => $request->boolean('is_bizmation_enabled'),
        ]);
        $settings->save();

        return $settings;
    }
}
