<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class MarketingSetting extends Model
{
    protected $fillable = [
        'pixel_id',
        'capi_token',
        'test_event_code',
        'gtm_id',
        'bizmation_token',
        'bizmation_inventory_id',
        'bizmation_check_duplicate',
        'is_pixel_enabled',
        'is_capi_enabled',
        'is_datalayer_enabled',
        'is_bizmation_enabled',
    ];

    protected $attributes = [
        'is_pixel_enabled'          => true,
        'is_capi_enabled'           => true,
        'is_datalayer_enabled'      => true,
        'is_bizmation_enabled'      => true,
        'bizmation_check_duplicate' => 'No',
    ];

    protected $casts = [
        'is_pixel_enabled'     => 'boolean',
        'is_capi_enabled'      => 'boolean',
        'is_datalayer_enabled' => 'boolean',
        'is_bizmation_enabled'  => 'boolean',
    ];

    public static function current(): self
    {
        try {
            if (!Schema::hasTable('marketing_settings')) {
                return new self();
            }
            $setting = self::first();
            if (!$setting) {
                $setting = self::create([
                    'is_pixel_enabled'     => true,
                    'is_capi_enabled'      => true,
                    'is_datalayer_enabled' => true,
                    'is_bizmation_enabled'  => true,
                ])->fresh();
            }
            return $setting;
        } catch (\Throwable $e) {
            return new self();
        }
    }

    public static function clearCache(): void
    {
        // Real-time load
    }
}