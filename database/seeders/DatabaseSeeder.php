<?php

namespace Database\Seeders;

use Database\Seeders\Central\StorageGeneralSeeder;
use Database\Seeders\Central\AppSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(InstallCentralSeeder::class);
//        $this->call(StorageGeneralSeeder::class);


        //esquema   =  Core
        //  $this->call(CountrySeed::class);
        //  $this->call(StateSeed::class);
        //  $this->call(CitySeeder::class);
        // $this->call(CitySeeder2::class);
        //  $this->call(CitySeeder3::class);
        //  $this->call(CitySeeder4::class);
        //   $this->call(CitySeeder5::class);



    }
}
