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
        Schema::create('app_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('app_id')->constrained('apps')->onDelete("cascade")->onUpdate("cascade");
            $table->enum('platform', ['android', 'ios', 'windows', 'linux', 'web']);
            $table->string('version_name');
            $table->integer('version_code');
            $table->text('release_notes')->nullable();
            $table->string('store_url')->nullable();
            $table->boolean('force_update')->default(false);
            $table->date('release_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_versions');
    }
};
