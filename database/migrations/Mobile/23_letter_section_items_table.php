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
        Schema::create('app.letter_section_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid('branch_id')->constrained('app.branches','id')->onDelete("cascade")->onUpdate("cascade");

            $table->foreignUuid('item_id')
                  ->constrained('app.items')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignUuid('letter_section_id')
                  ->constrained('app.letter_sections')
                  ->cascadeOnDelete()
      ->cascadeOnUpdate();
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
        Schema::dropIfExists('app.letter_section_items');
    }
};
