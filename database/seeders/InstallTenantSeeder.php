<?php

namespace Database\Seeders;

use Database\Seeders\Tenant\LetterSectionSeeder;
use Database\Seeders\Tenant\MenuTableSeeder;
use Database\Seeders\Tenant\PermissionTableSeeder;
use Database\Seeders\Tenant\RolePermissionTableSeeder;
use Database\Seeders\Tenant\RoleTableSeeder;
use Database\Seeders\Tenant\SiteTableSeeder;
use Database\Seeders\Tenant\ThemeTableSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class InstallTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Log::info("Ejecutando...");

        $this->call(MenuTableSeeder::class);
        $this->call(PermissionTableSeeder::class);

        $this->call(RoleTableSeeder::class);
        $this->call(SiteTableSeeder::class);
        $this->call(RolePermissionTableSeeder::class);
        $this->call(ThemeTableSeeder::class);

        $this->call(LetterSectionSeeder::class);


    }
}
