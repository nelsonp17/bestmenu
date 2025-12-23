<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Branch;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class ZoneFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Zone::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $branch = Branch::where('status', 5)->pluck('id')->toArray();
        // Generamos un nombre único como un solo string
        $name = implode(' ', $this->faker->unique()->words(2));

        return [
            'name' => $name,
            'description' => $this->faker->sentence,
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'branch_id' => $this->faker->randomElement($branch),
        ];
    }
}
