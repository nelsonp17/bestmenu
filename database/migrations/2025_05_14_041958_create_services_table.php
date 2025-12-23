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
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string("name");
            $table->text("description")->nullable();
            $table->text("term")->nullable();
            $table->json("plan")->nullable();
            $table->json("data")->nullable();
//            $table->float("price", 2);
            $table->text("billing_cycle");
            $table->boolean("trial_period")->default(false);
            $table->integer("trial_duration")->nullable(); // duracion en dias
            $table->boolean("is_test_instance")->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
