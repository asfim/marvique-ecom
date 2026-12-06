<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('utm_source')->nullable()->after('order_notes'); // fb, google etc
            $table->string('utm_medium')->nullable()->after('utm_source'); // cpc, ad etc
            $table->string('utm_campaign')->nullable()->after('utm_medium'); // Campaign name
            $table->string('utm_content')->nullable()->after('utm_campaign'); // Ad content name
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content']);
        });
    }
};