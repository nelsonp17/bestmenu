<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\OpeningHour;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpeningHourFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OpeningHour::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $branch = Branch::where('status', 5)->inRandomOrder()->first();
        return [
            'is_active' => $this->faker->boolean,
            'day_of_week' => $this->faker->dayOfWeek,
            'hours' => json_encode([['open' => '09:00', 'close' => '17:00']]),
            'branch_id' => $branch->id,
        ];
    }
}
