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
        Schema::create('app.stool', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('zone_stool_id')->constrained("app.zones_stools","id")->onDelete("cascade")->onUpdate("cascade");
            $table->unsignedTinyInteger('status');
            $table->text('description')->nullable();
            $table->integer('table_number');
            $table->integer('maximum_capacity')->nullable();
            $table->integer('minimum_capacity')->nullable();
            $table->integer('join')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.stool');
    }
};
