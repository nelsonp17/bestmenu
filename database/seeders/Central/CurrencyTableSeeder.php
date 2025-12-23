<?php

namespace Database\Seeders\Central;

use App\Models\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log; // Opcional para logging

class CurrencyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define los datos de las monedas que deben existir
        $currencies = [
            [
                'name'              => 'Dollars',
                'symbol'            => '$',
                'code'              => 'USD', // Usaremos 'code' como identificador único
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1,
            ],
            [
                'name'              => 'Euros',
                'symbol'            => '€',
                'code'              => 'EUR', // Usaremos 'code' como identificador único
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1,
            ],
            [
                'name'              => 'Rupee',
                'symbol'            => '₹',
                'code'              => 'INR',
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1, // Considera poner tasas de cambio reales si es necesario
            ],
            [
                'name'              => 'Taka',
                'symbol'            => '৳',
                'code'              => 'BDT',
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1,
            ],
            [
                'name'              => 'Naira',
                'symbol'            => '₦',
                'code'              => 'NGN',
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1,
            ],
            [
                'name'              => 'Peso', // Considera ser más específico (ej. Peso Argentino)
                'symbol'            => '₱', // Este símbolo es más común para el Peso Filipino. ARS usa '$'.
                'code'              => 'ARS',
                'is_cryptocurrency' => false,
                'exchange_rate'     => 1,
            ],
             // Puedes añadir más monedas aquí
        ];

        // Itera sobre las monedas definidas
        foreach ($currencies as $currencyData) {
            // Intenta encontrar la moneda por 'code'.
            // Si la encuentra, actualiza los demás campos.
            // Si no la encuentra, crea un nuevo registro.
            Currency::updateOrCreate(
                ['code' => $currencyData['code']], // Atributos para buscar (el identificador único)
                $currencyData // Valores para actualizar o crear
            );
        }

        $this->command->info('Monedas centrales sembradas/actualizadas exitosamente.');
    }
}
