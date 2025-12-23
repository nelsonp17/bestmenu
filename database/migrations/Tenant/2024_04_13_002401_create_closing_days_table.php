<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('closing_days', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date');
            $table->string('color');
            $table->foreignUuid('branch_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('closing_days');
    }
};
