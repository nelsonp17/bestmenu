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
        Schema::create('core.social_media', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Nombre de la red social (ej: Facebook, Twitter, Instagram)
            $table->string('name')->unique(); // Nombre único para evitar duplicados

            // URL del perfil de la red social (si aplica)
            $table->string('url')->nullable();

            // Icono o código para mostrar el icono (ej: 'facebook', 'twitter', clase de Font Awesome)
            $table->string('icon')->nullable();

            // Estado de la red social (activo/inactivo, visible/oculto)
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('core.social_media');
    }
};
