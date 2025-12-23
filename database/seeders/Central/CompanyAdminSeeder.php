<?php

namespace Database\Seeders\Central;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanyAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Company::first()==null){
            Company::create([
                'name' => 'Bestmenu',
                'email' => 'email@company.com',
                'nif' => 'A123456789',
                'website' => 'http://bestmenu.es',
                'phone' => '',
                'zip_code' => '',
                'address' => "",
                'cod_country' => 782,
                'cod_state' => 15441,
                'city_id' => 15441,
            ]);
        }

    }
}
