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
        Schema::create('letter_section_items', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('item_id')
                  ->constrained('public.items')->onDelete("cascade")->onUpdate("cascade");

            $table->foreignUuid('letter_section_id')
                  ->constrained('public.letter_sections')->onDelete("cascade")->onUpdate("cascade");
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
        Schema::dropIfExists('letter_section_items');
    }
};
