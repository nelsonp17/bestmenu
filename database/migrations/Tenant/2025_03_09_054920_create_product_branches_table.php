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
        Schema::create('product_branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('menu')->nullable()->constrained('menu_foods')->onDelete('CASCADE')->onUpdate('CASCADE');
            $table->foreignUuid('item')->nullable()->constrained('items')->onDelete('CASCADE')->onUpdate('CASCADE');
            $table->foreignUuid('branch_id')->constrained('branches')->onDelete("cascade")->onUpdate("cascade");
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
        Schema::dropIfExists('product_branches');
    }
};
