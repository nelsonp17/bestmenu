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
        Schema::create('template_emails', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 255);
            $table->bigInteger("template_id");
            $table->string("name_unique",255);
            $table->string("category",255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_emails');
    }
};
