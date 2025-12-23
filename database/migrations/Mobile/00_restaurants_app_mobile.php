<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS app');

        Schema::create('app.restaurants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id');
            $table->string('name', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('nif', 20)->nullable();
            $table->string('website')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('zip_code', 20)->nullable();
            $table->string('address')->nullable();
            $table->foreignId('cod_state')->constrained('core.states','codigo_state')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('city_id')->constrained('core.cities','id')->onDelete("cascade")->onUpdate("cascade");
            $table->boolean('is_active')->default(false);
            $table->string("logo")->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.restaurants');
    }
};
