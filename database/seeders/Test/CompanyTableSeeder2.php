<?php

namespace Database\Seeders\Test;


use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanyTableSeeder2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        Settings::group('company')->set([
//            'company_city'         => 'Irixoa',
//            'company_state'        => 'A Coruña',
//            'company_country_code' => 'ESP',
//            'company_address'      => 'Piso 10, Edf Santa Rosa, Irixoa, A Coruña'
//        ]);

        Company::create([
            'name' => "Irixoa",
            'email' => "info@inilabs.net",
            'phone' => "+13333846284",
            'website' => "https://irixoa.xyz",
            'nif' => "12345674A",
            'cod_country' => 782,
            'city_id'      => 120476,
            'cod_state'     => 15441,
            'zip_code' => "1216",
            'address' => "House : 25, Road No: 2, Block A, Mirpur-1, Dhaka 1216",
        ]);

        // $envService = new EnvEditor();
        // $envService->addData([
        //     'APP_NAME' => "FoodScan - QrCode Restaurant Menu Maker and Contactless Menu Ordering system"
        // ]);
        //Artisan::call('optimize:clear');
    }
}
