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
        Schema::create('template_email_actions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text("class_type");
            $table->text("class_method")->nullable();
            $table->text("action_type")->nullable();
            $table->foreignUuid('template_email_id')->constrained('template_emails','id')->onDelete("cascade")->onUpdate("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_email_actions');
    }
};
