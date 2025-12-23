<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->unique();
            $table->string('email');
            $table->string('nif');
            $table->string('website')->nullable();
            $table->string('phone');
            $table->string('zip_code');
            $table->text('address');

            $table->foreignId('cod_state')->constrained('core.states','codigo_state')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('city_id')->constrained('core.cities','id')->onDelete("cascade")->onUpdate("cascade");
            $table->timestamps();
        });

        Schema::create('core.companies', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->unique();
            $table->string('email');
            $table->string('nif');
            $table->string('website')->nullable();
            $table->string('phone');
            $table->string('zip_code');
            $table->text('address');

            $table->foreignId('cod_state')->constrained('core.states','codigo_state')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('city_id')->constrained('core.cities','id')->onDelete("cascade")->onUpdate("cascade");

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company');
        Schema::dropIfExists('core.companies');
    }
};
