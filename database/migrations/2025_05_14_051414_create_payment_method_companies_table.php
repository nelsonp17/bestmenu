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
        Schema::create('payment_method_companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('core.companies')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignUuid('payment_method_id')->constrained('payment_methods')->onDelete('cascade')->onUpdate('cascade');
            $table->string("encrypted_bank_account")->nullable(); // cuenta bancaria encriptada
            $table->text("mandate_url")->nullable(); // mandato pdf
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_method_companies');
    }
};
