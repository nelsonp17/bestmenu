<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('waiters_tables', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('dining_table_id')->nullable()->constrained('dining_tables')->onDelete("CASCADE")->onUpdate("CASCADE");
            $table->foreignUuid('stool_id')->nullable()->constrained('stools')->onDelete("CASCADE")->onUpdate("CASCADE");
            $table->foreignUuid('employee_id')->constrained('users')->onDelete("cascade")->onUpdate("cascade"); //waiter_id
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('waiters_tables');
    }
};
