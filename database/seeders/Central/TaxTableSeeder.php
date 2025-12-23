<?php

namespace Database\Seeders\Central;

// Quita la importación de TaxType si no la usas aquí
// use App\Enums\TaxType;
use App\Models\Tax;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log; // Opcional para logging

class TaxTableSeeder extends Seeder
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
                'name'       => 'IVA-0%',
                'tax_rate'   => 0,
                'status'     => true,
            ],
            [
                'name'       => 'IVA-5%',
                'tax_rate'   => 5,
                'status'     => true,
            ],
            [
                'name'       => 'IVA-10%',
                'tax_rate'   => 10,
                'status'     => true,
            ],
            [
                'name'       => 'IVA-21%',
                'tax_rate'   => 21,
                'status'     => true,
            ],
        ];

        // Itera sobre los impuestos definidos
        foreach ($taxes as $taxData) {
            // Intenta encontrar el impuesto por 'name'.
            // Si lo encuentra, actualiza los demás campos.
            // Si no lo encuentra, crea un nuevo registro.
            Tax::updateOrCreate(
                ['name' => $taxData['name']], // Atributos para buscar (el identificador único)
                $taxData // Valores para actualizar o crear
            );
        }

        $this->command->info('Impuestos centrales sembrados/actualizados exitosamente.');
    }
}
