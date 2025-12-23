<?php

use App\Enums\Ask;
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
        Schema::create('app.items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid("tax_id")->constrained('core.taxes','id')->onDelete("cascade")->onUpdate("cascade");
            $table->string('name');
            $table->string('slug');
            $table->longText('caution')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 13, 6)->default(0);
            $table->tinyInteger('status');
            $table->bigInteger('order')->default(1);
            $table->tinyInteger('is_featured');
            $table->integer('food_prep');
            $table->integer('prepared_by')->nullable();
            $table->boolean('is_main_image')->default(false);
            $table->json("offer")->nullable();
            $table->json("item")->nullable();
            $table->json("tax")->nullable();
            $table->json("addons")->nullable();
            $table->json("extras")->nullable();
            $table->json("variations")->nullable();
            $table->string('image')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.items');
    }
};
