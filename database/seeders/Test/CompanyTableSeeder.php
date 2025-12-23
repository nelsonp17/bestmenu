<?php

namespace Database\Seeders\Test;


use App\Http\Controllers\SettingController;
use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        Settings::group('company')->set([
//            'company_name'         => 'FoodScan - QrCode Restaurant Menu Maker and Contactless Menu Ordering system',
//            'company_email'        => 'info@inilabs.net',
//            'company_phone'        => '+13333846282',
//            'company_website'      => 'https://foodscan.xyz',
//            'company_city'         => 'Mirpur 1',
//            'company_state'        => 'Dhaka',
//            'company_country_code' => 'BGD',
//            'company_zip_code'     => '1216',
//            'company_address'      => 'House : 25, Road No: 2, Block A, Mirpur-1, Dhaka 1216'
//        ]);

        Company::create([
            'name' => "FoodScan - QrCode Restaurant Menu Maker and Contactless Menu Ordering system",
            'email' => "info@inilabs.net",
            'phone' => "+13333846282",
            'website' => "https://foodscan.xyz",
            'nif' => "12345678A",
            'cod_country' => 782,
            'city_id'      => 120476,
            'cod_state'     => 15441,
            'zip_code' => "1216",
            'address' => "House : 25, Road No: 2, Block A, Mirpur-1, Dhaka 1216",
        ]);
        SettingController::set( 'company_current', 'company', Company::first());

//        $envService = new EnvEditor();
//        $envService->addData([
//            'APP_NAME' => "FoodScan - QrCode Restaurant Menu Maker and Contactless Menu Ordering system"
//        ]);
//        Artisan::call('optimize:clear');
    }
}
