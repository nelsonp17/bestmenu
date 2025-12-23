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
        Schema::create('branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->boolean("is_main")->default(false);
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('zip_code')->nullable();
            $table->text('address')->nullable();

            // $table->foreignId('company_id')->constrained('companies','id');
//            $table->foreignId('company_id');
            $table->foreignId('cod_state')->nullable();
            $table->foreignId('cod_country')->nullable();
            $table->foreignId('city_id')->nullable();

            $table->unsignedTinyInteger('status')->default(\App\Enums\Status::ACTIVE)->comment(\App\Enums\Status::ACTIVE.'='.trans('statuse.'.\App\Enums\Status::ACTIVE).', ' .\App\Enums\Status::INACTIVE.'='.trans('statuse.'.\App\Enums\Status::INACTIVE));
//            $table->string('creator_type',)->nullable();
//            $table->bigInteger('creator_id',)->nullable();
//            $table->string('editor_type',)->nullable();
//            $table->bigInteger('editor_id',)->nullable();
            $table->text('description')->nullable();
            $table->string('option')->nullable();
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
        Schema::dropIfExists('branches');
    }
};
