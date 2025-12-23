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
        Schema::create('app.reserves', function (Blueprint $table) {
            $table->uuid('id')->primary(); // Clave primaria UUID

            // Referencia al Cliente
            $table->foreignUuid("customer_id")->nullable()->constrained("public.user_customers", 'id')->onDelete("cascade")->onUpdate("cascade");
            $table->text("customer_name")->nullable();
            $table->text("customer_phone")->nullable();
            $table->string("customer_country_code", 10)->nullable();

            // Detalles de la Reserva
            $table->dateTime('reservation_datetime');
            $table->integer('duration_minutes')->default(90);
            $table->integer('number_of_guests');
            // pendiente, confirmado, sentado, cancelado, no presentado, completado
            $table->string('status', 30)->default('pending'); // pending, confirmed, seated, cancelled, no_show, completed

            // Para un grupo de mesas combinadas (referencia al UUID del grupo)
            // NOTA: 'assigned_group_uuid' no es una clave foránea formal, sino una referencia lógica al 'group_uuid' en 'table_combinations'.
            $table->uuid('assigned_group_uuid')->nullable();

            // Notas
            $table->text('staff_notes')->nullable();
            $table->text('zone_notes')->nullable();
            $table->foreignUuid('branch_id')->constrained('app.branches','id')->onDelete("cascade")->onUpdate("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.reserves');
    }
};
