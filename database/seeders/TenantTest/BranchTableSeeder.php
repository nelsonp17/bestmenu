<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Status;
use App\Http\Controllers\SettingController;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Database\Seeder;

class BranchTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //$company = Company::first();
        $companyId = SettingController::get("company", 'company_id');

        if(!empty($companyId)){
            Branch::create([
                'name'      => 'Mirpur-1 (main)',
                'email'     => 'mirpur@inilabs.xyz',
                'phone'     => '+536464646464',
                'latitude'  => 23.8042375,
                'longitude' => 90.3525979,
                'cod_country' => 782,
                'city_id'      => 120476,
                'cod_state'     => 15441,
                'zip_code'  => '1216',
                'address'   => 'House : 25, Road No: 2, Block A, Mirpur-1, Dhaka 1216',
                'status'    => Status::ACTIVE,
//                'company_id' => $companyId,
            ]);

            Branch::create([
                'name'      => 'Gulshan-1',
                'email'     => 'gulshan@inilabs.xyz',
                'phone'     => '+1243535366',
                'latitude'  => 23.7948597,
                'longitude' => 90.4083123,
                'cod_country' => 782,
                'cod_state'     => 15444,
                'city_id'      => 120862,
                'zip_code'  => '1212',
                'address'   => '1st floor, Adam Building, House: 41 Road: 52, Dhaka 1212',
                'status'    => Status::ACTIVE,
//                'company_id' => $companyId,
            ]);

        }

    }
}
