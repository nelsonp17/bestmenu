<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // $table->unsignedBigInteger('type_id');
            // $table->foreign('type_id')->references('id')->on('notification_type')->onDelete('cascade');
            $table->dateTime('sent_date');//fecha en la que se envio
            $table->text('message')->nullable();
            $table->text('fiscalInfo')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS notification CASCADE');
    }
};
