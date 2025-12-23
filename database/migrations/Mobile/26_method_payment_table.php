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
        Schema::create('app.method_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string("name");
            $table->boolean("status");
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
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
        Schema::dropIfExists('app.method_payments');
    }
};
