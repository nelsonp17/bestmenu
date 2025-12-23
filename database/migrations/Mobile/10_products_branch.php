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
        Schema::create('app.products_branch', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignUuid('branch_id')->constrained('app.branches')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignUuid("item_id")->nullable();
//            $table->foreignUuid("item_id")->nullable()->constrained("app.items")->cascadeOnUpdate()->cascadeOnDelete();
//            $table->foreignUuid("menu_id")->nullable()->constrained("app.menus")->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignUuid("menu_id")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.products_branch');
    }
};
