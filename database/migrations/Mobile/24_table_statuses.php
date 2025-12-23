<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('app.table_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('dining_table_id')->nullable()->foreign('dining_table_id')->references('id')->on('app.dining_tables')->onDelete('cascade')->onUpdate('cascade');
            $table->uuid('stool_id')->nullable()->foreign('stool_id')->references('id')->on('app.stool')->onDelete('cascade')->onUpdate('cascade');

            $table->string('status', 20)->default('free'); // 'free', 'occupied', 'in_cleaning'
            $table->boolean('is_reserved')->default(false);
            $table->boolean('is_reserve_cancelled')->default(false);
            $table->boolean('is_combined')->default(false);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('app.table_statuses');
    }
};
