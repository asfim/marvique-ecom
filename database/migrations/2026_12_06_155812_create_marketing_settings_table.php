<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_settings', function (Blueprint $table) {
            $table->id();
            $table->string('pixel_id')->nullable();
            $table->text('capi_token')->nullable();
            $table->string('test_event_code')->nullable();
            $table->string('gtm_id')->nullable();
            $table->text('bizmation_token')->nullable();
            $table->string('bizmation_inventory_id')->nullable();
            $table->string('bizmation_check_duplicate')->default('No');
            $table->boolean('is_pixel_enabled')->default(true);
            $table->boolean('is_capi_enabled')->default(true);
            $table->boolean('is_datalayer_enabled')->default(true);
            $table->boolean('is_bizmation_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_settings');
    }
};
