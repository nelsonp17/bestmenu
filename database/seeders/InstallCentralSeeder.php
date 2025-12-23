<?php

namespace Database\Seeders;

//use Database\Seeders\Central\AllowedOriginDinerSeeder;
use Database\Seeders\Central\AppSeeder;
use Database\Seeders\Central\ClientsSeeder;
use Database\Seeders\Central\CompanyAdminSeeder;
use Database\Seeders\Central\CurrencyTableSeeder;
use Database\Seeders\Central\EmailSeeder;
use Database\Seeders\Central\LanguageTableSeeder;
use Database\Seeders\Central\PageSeeder;
use Database\Seeders\Central\PaymentMethodsTableSeeder;
use Database\Seeders\Central\ServicesTableSeeder;
use Database\Seeders\Central\StorageGeneralSeeder;
use Database\Seeders\Central\TaxTableSeeder;
use Database\Seeders\Central\ThemeTableSeeder;
use Database\Seeders\Central\TypeRestaurantTableSeeder;
use Database\Seeders\Central\UserAdminSeeder;
use Database\Seeders\Core\CountrySpainSeeder;
use Illuminate\Database\Seeder;

class InstallCentralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Subiendo el storage
        $this->call(StorageGeneralSeeder::class);
        $this->call(LanguageTableSeeder::class);
        $this->call(ThemeTableSeeder::class);

        $this->call(CountrySpainSeeder::class);
        $this->call(CompanyAdminSeeder::class);
        $this->call(UserAdminSeeder::class);
        //$this->call(AllowedOriginDinerSeeder::class);

        $this->call(TaxTableSeeder::class);
        $this->call(CurrencyTableSeeder::class);
        $this->call(EmailSeeder::class);
        $this->call(PaymentMethodsTableSeeder::class);
        $this->call(ServicesTableSeeder::class);
        $this->call(PageSeeder::class);
        $this->call(TypeRestaurantTableSeeder::class);
        $this->call(AppSeeder::class);
        $this->call(ClientsSeeder::class);
    }
}
