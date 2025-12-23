<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\MenuFood;
use App\Models\MenuFoodStarter;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFoodStarterFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MenuFoodStarter::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $menu = MenuFood::where('status', 5)->pluck('id')->toArray();

        return [
            'menu_food_id' => $this->faker->randomElement($menu),
            'name' => $this->faker->word,
            'price' => $this->faker->randomFloat(2, 1, 100),
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'food_prep' => $this->faker->randomNumber(),
            'prepared_by' => $this->faker->randomNumber(),
        ];
    }
}
