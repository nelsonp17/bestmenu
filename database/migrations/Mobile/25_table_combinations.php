<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 3. Combinación de Mesas (table_combinations)
        Schema::create('app.table_combinations', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('group_uuid'); // UUID que identifica el conjunto de mesas.

            $table->uuid('dining_table_id')->nullable()->foreign('dining_table_id')->references('id')->on('app.dining_tables')->onDelete('cascade')->onUpdate('cascade');
            $table->uuid('stool_id')->nullable()->foreign('stool_id')->references('id')->on('app.stool')->onDelete('cascade')->onUpdate('cascade');

            $table->boolean('is_main_table')->default(false);

            // La combinación (group_uuid, table_id) debe ser única
            $table->unique(['group_uuid', 'dining_table_id', 'stool_id']);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('app.table_combinations');
    }
};
