<?php

namespace Database\Seeders;

use Database\Seeders\Central\CurrencyTableSeeder;
use Database\Seeders\Tenant\SiteTableSeeder;
use Database\Seeders\TenantTest\BusinessDayTableSeeder;
use Database\Seeders\TenantTest\DiningTableTableSeeder;
use Database\Seeders\TenantTest\ItemAddonTableSeeder;
use Database\Seeders\TenantTest\ItemAttributeTableSeeder;
use Database\Seeders\TenantTest\ItemExtraTableSeeder;
use Database\Seeders\TenantTest\ItemTableSeeder;
use Database\Seeders\TenantTest\ItemVariationTableSeeder;
use Database\Seeders\TenantTest\MenuFoodDessertTableSeeder;
use Database\Seeders\TenantTest\MenuFoodDrinkTableSeeder;
use Database\Seeders\TenantTest\MenuFoodMainTableSeeder;
use Database\Seeders\TenantTest\MenuFoodStarterTableSeeder;
use Database\Seeders\TenantTest\MenuFoodTableSeeder;
use Database\Seeders\TenantTest\NotificationTableSeeder;
use Database\Seeders\TenantTest\OfferTableSeeder;
use Database\Seeders\TenantTest\OrderItemTableSeeder;
use Database\Seeders\TenantTest\OrderMenuFoodTableSeeder;
use Database\Seeders\TenantTest\OrderSetupTableSeeder;
use Database\Seeders\TenantTest\OrderTableSeeder;
use Database\Seeders\TenantTest\StorageItemsSeeder;
use Database\Seeders\TenantTest\StorageMenuFoodSeeder;
use Database\Seeders\TenantTest\TransactionTableSeeder;
use Database\Seeders\TenantTest\UserTableSeeder;
use Database\Seeders\TenantTest\ZoneTableSeeder;
use Illuminate\Database\Seeder;

class InstallTenantTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(StorageItemsSeeder::class);
        $this->call(StorageMenuFoodSeeder::class);

        $this->call(SiteTableSeeder::class);
        $this->call(NotificationTableSeeder::class);
        $this->call(CurrencyTableSeeder::class);
        $this->call(UserTableSeeder::class);
        $this->call(OrderSetupTableSeeder::class);
        $this->call(ItemAttributeTableSeeder::class);
        $this->call(ItemTableSeeder::class);
        $this->call(ItemVariationTableSeeder::class);
        $this->call(ItemExtraTableSeeder::class);
        $this->call(ItemAddonTableSeeder::class);
        $this->call(MenuFoodTableSeeder::class);
        $this->call(MenuFoodMainTableSeeder::class);
        $this->call(MenuFoodDrinkTableSeeder::class);
        $this->call(MenuFoodDessertTableSeeder::class);
        $this->call(MenuFoodStarterTableSeeder::class);
        $this->call(OfferTableSeeder::class);

        $this->call(OrderTableSeeder::class);
        $this->call(OrderItemTableSeeder::class);
        $this->call(OrderMenuFoodTableSeeder::class);
        $this->call(TransactionTableSeeder::class);
        $this->call(ZoneTableSeeder::class);
        $this->call(DiningTableTableSeeder::class);
        $this->call(BusinessDayTableSeeder::class);





    }
}
