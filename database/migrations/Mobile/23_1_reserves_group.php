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
        Schema::create('app.reserve_group', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('group_uuid'); // UUID que identifica el conjunto de mesas.

            $table->uuid('dining_table_id')->nullable()->foreign('dining_table_id')->references('id')->on('app.dining_tables')->onDelete('cascade')->onUpdate('cascade');
            $table->uuid('stool_id')->nullable()->foreign('stool_id')->references('id')->on('app.stool')->onDelete('cascade')->onUpdate('cascade');

            $table->boolean('is_main_table')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.reserve_group');
    }
};
