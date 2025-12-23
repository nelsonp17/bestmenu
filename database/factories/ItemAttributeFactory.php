<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Branch;
use App\Models\ItemAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemAttributeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ItemAttribute::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $branches = Branch::where('status', 5)->pluck('id')->toArray();
        return [
            'name' => $this->faker->word,
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'branch_id' => $this->faker->randomElement($branches),
        ];
    }
}
