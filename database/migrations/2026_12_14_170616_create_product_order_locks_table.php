<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_order_locks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('guest_token', 64)->nullable();
            $table->string('customer_phone', 20)->nullable();
            $table->timestamp('ordered_at');
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->unique(['order_id', 'product_id']);
            $table->index(['user_id', 'product_id', 'expires_at']);
            $table->index(['guest_token', 'product_id', 'expires_at']);
            $table->index(['customer_phone', 'product_id', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_order_locks');
    }
};
