<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketing_settings', function (Blueprint $table) {
            $table->text('bizmation_token')->nullable()->after('gtm_id');
            $table->string('bizmation_inventory_id')->nullable()->after('bizmation_token');
            $table->string('bizmation_check_duplicate')->default('No')->after('bizmation_inventory_id');
            $table->boolean('is_bizmation_enabled')->default(true)->after('is_datalayer_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('marketing_settings', function (Blueprint $table) {
            $table->dropColumn([
                'bizmation_token',
                'bizmation_inventory_id',
                'bizmation_check_duplicate',
                'is_bizmation_enabled',
            ]);
        });
    }
};