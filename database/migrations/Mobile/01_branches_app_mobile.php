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
        Schema::create('app.branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->boolean("is_main")->default(false);
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('zip_code')->nullable();
            $table->unsignedTinyInteger('status')->default(\App\Enums\Status::ACTIVE)->comment(\App\Enums\Status::ACTIVE.'='.trans('statuse.'.\App\Enums\Status::ACTIVE).', ' .\App\Enums\Status::INACTIVE.'='.trans('statuse.'.\App\Enums\Status::INACTIVE));
            $table->foreignId('cod_state')->constrained('core.states','codigo_state')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignId('city_id')->constrained('core.cities','id')->onDelete("cascade")->onUpdate("cascade");
            $table->text('description')->nullable();
            $table->string('option')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.branches');
    }
};
