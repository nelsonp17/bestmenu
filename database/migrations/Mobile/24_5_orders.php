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
        Schema::create('app.orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('restaurant_id')->constrained('app.restaurants','id')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid('branch_id')->constrained('app.branches','id')->onDelete("cascade")->onUpdate("cascade");
            $table->foreignUuid("customer_id")->constrained("public.user_customers", 'id')->onDelete("cascade")->onUpdate("cascade");
            $table->string("serial")->nullable();

            // Camarero responsable (Puede ser NULL si el pedido viene directo de la app)
            $table->uuid('waiter_id')->nullable();

            // Mesa física (Puede ser NULL si es para llevar/delivery)
            $table->uuid('assigned_group_uuid')->nullable();

            // Enlace futuro a Reservas
            $table->uuid('reserve_id')->nullable();
            $table->foreign('reserve_id')->references('id')->on('app.reserves')->onDelete('cascade')->onUpdate('cascade');

            // Tiempos y Estado
            $table->dateTime('order_datetime'); // Momento del pedido, antes 'fecha_hora_pedido'

            // Estado actual del pedido
            $table->string('status', 50)->default('pending'); // Enum: pending, preparing, ready_to_serve, served, paid, cancelled

            // Tipo de servicio
            $table->string('type_order', 20); // Enum: dine_in (Salón), take_away (Para llevar), delivery (Domicilio)

            // Finanzas (Los pagos son gestionados por el restaurante)
            $table->decimal('subtotal', 10, 2); // Antes 'total_sin_impuestos'
            $table->decimal('tax_amount', 10, 2); // Antes 'impuestos_monto'
            $table->decimal('total', 10, 2); // Antes 'total_final'

            // Observaciones
            $table->text('customer_notes')->nullable(); // Notas del cliente, antes 'observaciones_cliente'
            $table->json("products")->nullable();
            $table->json("requests")->nullable();
            $table->json("data")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app.orders');
    }
};
