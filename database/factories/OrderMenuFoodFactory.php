<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\MenuFood;
use App\Models\Order;
use App\Models\OrderMenuFood;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderMenuFoodFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OrderMenuFood::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Obtenemos los IDs existentes para mejorar el rendimiento.
        $orders = Order::where('status', 5)->pluck('id')->toArray();
        $branches = Branch::pluck('id')->toArray();
        $menuFoods = MenuFood::pluck('id')->toArray();

        return [
            'order_id' => $this->faker->randomElement($orders),
            'branch_id' => $this->faker->randomElement($branches),
            'menu_food_id' => $this->faker->randomElement($menuFoods),
            'quantity' => $this->faker->randomNumber(1),
            'discount' => $this->faker->randomFloat(2, 0, 10),
            'tax_name' => $this->faker->word,
            'tax_rate' => $this->faker->randomFloat(2, 0, 20),
            'tax_type' => $this->faker->randomNumber(1),
            'tax_amount' => $this->faker->randomFloat(2, 0, 5),
            'price' => $this->faker->randomFloat(2, 10, 100),
            'menu_food_variations' => json_encode(['size' => 'large']),
            'menu_food_extras' => json_encode(['cheese' => 'extra']),
            'menu_food_variation_total' => $this->faker->randomFloat(2, 0, 20),
            'menu_food_extra_total' => $this->faker->randomFloat(2, 0, 10),
            'total_price' => $this->faker->randomFloat(2, 20, 150),
            'instruction' => $this->faker->sentence,
        ];
    }
}
