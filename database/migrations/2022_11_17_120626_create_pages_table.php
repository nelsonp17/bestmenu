<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('core.pages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('slug');
            $table->longText('description');
            $table->string('status')->default('INACTIVE');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core.pages');
    }
};
