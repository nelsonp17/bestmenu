<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Item;
use App\Models\ItemExtra;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemExtraFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ItemExtra::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $items = Item::where('status', 5)->pluck('id')->toArray();
        return [
            'item_id' => $this->faker->randomElement($items),
            'name' => $this->faker->word,
            'price' => $this->faker->randomFloat(2, 1, 100),
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
        ];
    }
}
