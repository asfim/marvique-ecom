<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Which size chart a product shows: null = auto (category, then default), "custom", "none",
     * "default" or "category_{id}".
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('size_chart_source', 30)->nullable()->after('size_chart');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('size_chart_source');
        });
    }
};
