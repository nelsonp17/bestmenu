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
        Schema::create('storages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text("file_id");
            $table->text("mime_type");
            $table->text("file_name")->nullable();
            $table->text("class_type");
            $table->text("class_id");
            $table->text("bucket_id");
            $table->text("order")->default("1");
            $table->text("tenant_id")->nullable()->default('central');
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
        Schema::dropIfExists('storages');
    }
};
