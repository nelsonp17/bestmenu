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
        Schema::create('stools', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('zone_stool_id')->constrained('zones_stools')->onDelete("cascade")->onUpdate("cascade");
            $table->unsignedTinyInteger('status')->nullable();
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
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stools');
    }
};
