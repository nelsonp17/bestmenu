<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\ClosingDay;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClosingDayFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ClosingDay::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'date' => $this->faker->date(),
            'color' => $this->faker->hexColor,
            'branch_id' => Branch::factory(),
        ];
    }
}
