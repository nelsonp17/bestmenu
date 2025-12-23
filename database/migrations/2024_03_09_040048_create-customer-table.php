<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\Status;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email');

            $table->string('password')->nullable();
            $table->string('nif')->nullable();
            $table->string('address')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('country_code')->nullable();
            $table->string('phone')->nullable();
            $table->boolean("is_mobile")->default(false);

            $table->foreignId('cod_state')->nullable();
            $table->foreignId('cod_country')->nullable();
            $table->foreignId('city_id')->nullable();


            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_customers');
    }
};
