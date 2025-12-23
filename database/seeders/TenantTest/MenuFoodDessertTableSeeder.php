<?php

namespace Database\Seeders\TenantTest;


use App\Enums\Status;
use App\Models\MenuFoodDessert;
use Illuminate\Database\Seeder;

class MenuFoodDessertTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        MenuFoodDessert::insert([
            [
                'menu_food_id'    => 26,
                'name'       => 'Mushrooms',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 27,
                'name'       => 'Onion',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 27,
                'name'       => 'Mushrooms',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 31,
                'name'       => 'Bacon',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 31,
                'name'       => 'Chilli fries',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
