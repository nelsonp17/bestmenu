<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppVersion>
 */
use App\Models\App;

class AppVersionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $apps = App::pluck('id')->toArray();
        return [
            'app_id' => $this->faker->randomElement($apps),
            'platform' => $this->faker->randomElement(['android', 'ios']),
            'version_name' => $this->faker->regexify('[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,2}'),
            'version_code' => $this->faker->unique()->randomNumber(6),
            'release_notes' => $this->faker->paragraph(),
            'store_url' => $this->faker->url(),
            'force_update' => $this->faker->boolean(),
            'release_date' => $this->faker->date(),
        ];
    }
}
