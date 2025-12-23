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
        Schema::create('letter_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('order');
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignUuid('branch_id')->constrained('branches')->onDelete("cascade")->onUpdate("cascade");
            $table->enum('status', ['ACTIVE', 'INACTIVE']);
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
        Schema::dropIfExists('letter_sections');
    }
};
