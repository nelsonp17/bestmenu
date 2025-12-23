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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string("provider"); // e.g., 'stripe', 'paypal', 'domiciliación'
            $table->string("provider_customer_id")->nullable(); // -- ID from the payment provider
            $table->string("method_type"); // e.g., 'credit_card', 'paypal_account', 'bank_account'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
