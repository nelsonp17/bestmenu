<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\LetterSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterSectionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = LetterSection::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $max = LetterSection::max('order');
        $branches = Branch::where('status', 5)->pluck('id')->toArray();
        return [
            'order' => ($max ?? 0) +1,
            'name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'branch_id' => $this->faker->randomElement($branches),
            'status' => $this->faker->randomElement(['ACTIVE', 'INACTIVE']),
        ];
    }
}
