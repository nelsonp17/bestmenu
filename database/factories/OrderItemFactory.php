<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OrderItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Obtenemos los IDs existentes para mejorar el rendimiento.
        // Esto evita crear un nuevo modelo relacionado por cada OrderItem.
        $orders = Order::where('status', 5)->pluck('id')->toArray();
        $branches = Branch::pluck('id')->toArray();
        $items = Item::pluck('id')->toArray();

        return [
            // Si no existen registros, creamos uno para evitar errores al sembrar.
            'order_id' => $this->faker->randomElement($orders),
            'branch_id' => $this->faker->randomElement($branches),
            'item_id' => $this->faker->randomElement($items),

            'quantity' => $this->faker->randomNumber(1),
            'discount' => $this->faker->randomFloat(2, 0, 10),
            'tax_name' => $this->faker->word,
            'tax_rate' => $this->faker->randomFloat(2, 0, 20),
            'tax_type' => $this->faker->randomNumber(1),
            'tax_amount' => $this->faker->randomFloat(2, 0, 5),
            'price' => $this->faker->randomFloat(2, 10, 100),
            'item_variations' => json_encode(['size' => 'large']),
            'item_extras' => json_encode(['cheese' => 'extra']),
            'item_variation_total' => $this->faker->randomFloat(2, 0, 20),
            'item_extra_total' => $this->faker->randomFloat(2, 0, 10),
            'total_price' => $this->faker->randomFloat(2, 20, 150),
            'instruction' => $this->faker->sentence,
        ];
    }
}
