<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('database_backups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('database_name');
            $table->string("connection_name")->nullable();
            $table->string("disk");
            $table->string("file_path");
            $table->unsignedInteger("file_size");
            $table->enum("status", ['success', 'failed']);
            $table->text("message")->nullable();
            $table->foreignUuid("initiated_by_user_id")->nullable()->constrained("users")->nullOnDelete();
            $table->timestamp("created_at")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('database_backups');
    }
};
