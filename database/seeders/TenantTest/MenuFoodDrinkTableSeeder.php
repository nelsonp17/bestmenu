<?php

namespace Database\Seeders\TenantTest;


use App\Enums\Status;
use App\Models\MenuFoodDrink;
use Illuminate\Database\Seeder;

class MenuFoodDrinkTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MenuFoodDrink::insert([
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
        ]);
    }
}
