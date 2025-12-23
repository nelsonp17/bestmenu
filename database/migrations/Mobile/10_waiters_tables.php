<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('app.waiters_tables', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid('branch_id')->constrained('app.branches','id')->onDelete("cascade")->onUpdate("cascade");

            $table->foreignUuid('dining_table_id')->nullable()->constrained('app.dining_tables')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid('stool_id')->nullable()->constrained('app.stool')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid('employee_id'); //waiter_id
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('app.waiters_tables');
    }
};
