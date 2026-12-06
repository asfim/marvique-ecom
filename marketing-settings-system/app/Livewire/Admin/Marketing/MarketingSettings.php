<?php

namespace App\Livewire\Admin\Marketing;

use Livewire\Component;
use App\Models\MarketingSetting;
use App\Services\MetaCapiService;
use App\Services\BizmationService;

class MarketingSettings extends Component
{
    public $pixel_id;
    public $capi_token;
    public $test_event_code;
    public $gtm_id;

    // BizMation Fields
    public $bizmation_token;
    public $bizmation_inventory_id;
    public $bizmation_check_duplicate = 'No';

    public $is_pixel_enabled = true;
    public $is_capi_enabled = true;
    public $is_datalayer_enabled = true;
    public $is_bizmation_enabled = true;

    public $testResult = null;
    public $bizTestResult = null;

    public function mount()
    {
        $settings = MarketingSetting::current();
        if ($settings) {
            $this->pixel_id                  = $settings->pixel_id;
            $this->capi_token                = $settings->capi_token;
            $this->test_event_code           = $settings->test_event_code;
            $this->gtm_id                    = $settings->gtm_id;
            $this->bizmation_token           = $settings->bizmation_token;
            $this->bizmation_inventory_id    = $settings->bizmation_inventory_id;
            $this->bizmation_check_duplicate = $settings->bizmation_check_duplicate ?: 'No';
            $this->is_pixel_enabled          = $settings->is_pixel_enabled;
            $this->is_capi_enabled           = $settings->is_capi_enabled;
            $this->is_datalayer_enabled      = $settings->is_datalayer_enabled;
            $this->is_bizmation_enabled      = $settings->is_bizmation_enabled;
        }
    }

    public function saveSettings()
    {
        $this->validate([
            'pixel_id'                  => 'nullable|string|max:100',
            'capi_token'                => 'nullable|string',
            'test_event_code'           => 'nullable|string|max:100',
            'gtm_id'                    => 'nullable|string|max:100',
            'bizmation_token'           => 'nullable|string',
            'bizmation_inventory_id'    => 'nullable|string|max:100',
            'bizmation_check_duplicate' => 'required|in:Yes,No',
        ]);

        $settings = MarketingSetting::first() ?? new MarketingSetting();
        $settings->fill([
            'pixel_id'                  => trim((string) $this->pixel_id),
            'capi_token'                => trim((string) $this->capi_token),
            'test_event_code'           => trim((string) $this->test_event_code),
            'gtm_id'                    => trim((string) $this->gtm_id),
            'bizmation_token'           => trim((string) $this->bizmation_token),
            'bizmation_inventory_id'    => trim((string) $this->bizmation_inventory_id),
            'bizmation_check_duplicate' => $this->bizmation_check_duplicate,
            'is_pixel_enabled'          => (bool) $this->is_pixel_enabled,
            'is_capi_enabled'           => (bool) $this->is_capi_enabled,
            'is_datalayer_enabled'      => (bool) $this->is_datalayer_enabled,
            'is_bizmation_enabled'      => (bool) $this->is_bizmation_enabled,
        ]);
        $settings->save();

        session()->flash('success', 'Marketing & BizMation API settings saved successfully!');
    }

    public function sendTestEvent()
    {
        $this->saveSettings();

        $this->testResult = MetaCapiService::sendEvent(
            eventName: 'Purchase',
            customData: [
                'currency'     => 'BDT',
                'value'        => 1250,
                'content_name' => 'Localhost Test Product',
                'content_ids'  => ['TEST_SKU_101'],
                'content_type' => 'product',
            ],
            customerData: [
                'name'  => 'Test Guest Customer',
                'phone' => '01711223344',
                'email' => 'guest@example.com',
                'city'  => 'Dhaka',
            ]
        );
    }

    public function sendTestBizmation()
    {
        $this->saveSettings();

        $this->bizTestResult = BizmationService::sendFailedOrder(
            customerData: [
                'uid'     => 'test-uid-' . time(),
                'name'    => 'Test BizMation Customer',
                'phone'   => '01700000000',
                'city'    => 'Dhaka',
                'address' => 'House 10, Road 5, Dhanmondi',
            ],
            cartItems: [
                [
                    'name'       => 'QuiconBD Test Heel',
                    'price'      => 1450,
                    'quantity'   => 1,
                    'attributes' => ['Size' => '38', 'Color' => 'Black'],
                ]
            ],
            shippingCharge: 60
        );
    }

    public function render()
    {
        return view('livewire.admin.marketing.marketing-settings')
            ->layout('layouts.admin');
    }
}