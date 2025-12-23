<?php

namespace Database\Seeders\Central;

use App\Models\UserCustomer;
use Illuminate\Database\Seeder;

class ClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                'name' => 'Clientes varios',
                'email' => '',
                'is_mobile' => true,
            ]
        ];

        foreach ($user as $currencyData) {
            // Intenta encontrar la moneda por 'code'.
            // Si la encuentra, actualiza los demás campos.
            // Si no la encuentra, crea un nuevo registro.
            UserCustomer::updateOrCreate(
                ['name' => $currencyData['name']], // Atributos para buscar (el identificador único)
                $currencyData // Valores para actualizar o crear
            );
        }
        $this->command->info('Clientes varios sembrados/actualizados exitosamente.');

    }
}
