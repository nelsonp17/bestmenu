<?php

namespace Database\Seeders\Central;

// Quita la importación de TaxType si no la usas aquí
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log; // Opcional para logging

class PaymentMethodsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define los datos de los impuestos que deben existir
        $taxes = [
            [
                'provider' => 'direct_debit', // domiciliación
                'provider_customer_id' => null,
                'method_type' => 'bank_account',
            ],
            [
                'provider' => 'paypal',
                'provider_customer_id' => null,
                'method_type' => 'paypal_account',
            ],
            [
                'provider' => 'stripe',
                'provider_customer_id' => null,
                'method_type' => 'credit_card',
            ],
        ];

        // Itera sobre los impuestos definidos
        foreach ($taxes as $taxData) {
            // Intenta encontrar el impuesto por 'name'.
            // Si lo encuentra, actualiza los demás campos.
            // Si no lo encuentra, crea un nuevo registro.
            PaymentMethod::updateOrCreate(
                ['provider' => $taxData['provider']], // Atributos para buscar (el identificador único)
                $taxData // Valores para actualizar o crear
            );
        }

        $this->command->info('Metodos de pagos agregados/actualizados exitosamente.');
    }
}
