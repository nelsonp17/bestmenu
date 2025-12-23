<?php

namespace Database\Seeders\TenantTest;


use App\Enums\Status;
use App\Models\MenuFoodStarter;
use Illuminate\Database\Seeder;

class MenuFoodStarterTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MenuFoodStarter::insert([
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
                'menu_food_id'    => 28,
                'name'       => 'Onion',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 28,
                'name'       => 'Mushrooms',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 29,
                'name'       => 'Onion',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 29,
                'name'       => 'Mushrooms',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 31,
                'name'       => 'Avocado',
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
