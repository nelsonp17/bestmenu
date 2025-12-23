<?php

namespace Database\Seeders\TenantTest;


use App\Enums\Status;
use App\Models\MenuFoodMain;
use Illuminate\Database\Seeder;

class MenuFoodMainTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MenuFoodMain::insert([
            [
                'menu_food_id'    => 6,
                'name'       => 'Add Tomato',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 6,
                'name'       => 'Add Lettuce',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 6,
                'name'       => 'Add Onion',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 6,
                'name'       => 'Add Patty',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 7,
                'name'       => 'Add Tomato',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 7,
                'name'       => 'Add Lettuce',
                'price'      => '.50',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'menu_food_id'    => 26,
                'name'       => 'Mushrooms',
                'price'      => '1.00',
                'status'     => Status::ACTIVE,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
