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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('core.companies')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignUuid('service_id')->nullable()->constrained('services')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignUuid('payment_method_id')->nullable()->constrained('payment_methods')->onDelete('cascade')->onUpdate('cascade');
            $table->dateTime('suspended_at')->nullable(); // fecha que fue suspendida
            $table->dateTime('starts_at')->nullable(); // fecha que inicio la suscripción
            $table->dateTime('ends_at')->nullable(); // fecha que finalizo la suscripción
            $table->foreignUuid("suspended_by"); // usuario quien lo suspendio
            $table->dateTime("trial_ends_at")->nullable(); // fecha que finalizo la prueba
            $table->boolean("is_trial")->default(false); // si es prueba o no
            $table->boolean("is_demo")->default(false); // si es demo o no
            $table->string("status")->nullable(); // active, cancelled, trial, expired_trial, demo, suspended, pending


            $table->json("data")->nullable();
            $table->string("plan")->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
