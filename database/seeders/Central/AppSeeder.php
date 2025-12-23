<?php

namespace Database\Seeders\Central;

use Illuminate\Database\Seeder;
use App\Models\App;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        App::updateOrCreate([
            'name' => 'Bestmenu Employee',
            'description' => 'Aplicación para que los empleados del restaurante gestionen pedidos, mesas y tareas diarias.'
        ]);

        App::updateOrCreate([
            'name' => 'Bestmenu Customers',
            'description' => 'Aplicación para que los clientes exploren menús, realicen pedidos, hagan reservas y accedan a ofertas exclusivas.'
        ]);
    }
}
