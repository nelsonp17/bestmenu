<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Item;
use App\Models\ItemAttribute;
use App\Models\ItemVariation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemVariationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ItemVariation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $items = Item::where('status', 5)->pluck('id')->toArray();
        $item_attributes = ItemAttribute::where('status', 5)->pluck('id')->toArray();
        return [
            'item_id' => $this->faker->randomElement($items),
            'item_attribute_id' => $this->faker->randomElement($item_attributes),
            'name' => $this->faker->word,
            'price' => $this->faker->randomFloat(2, 0, 100),
            'caution' => $this->faker->sentence,
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
        ];
    }
}
