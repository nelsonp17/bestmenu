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
        Schema::create('app.favorites', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            // $table->foreignUuid('branch_id')->constrained('app.branches','id')->onDelete("cascade")->onUpdate("cascade");

            $table->foreignUuid("customer_id")->constrained("public.user_customers", 'id')->onDelete("cascade")->onUpdate("cascade");
            $table->json("restaurants")->nullable();
            $table->json("data")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.favorites');
    }
};
