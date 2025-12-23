<?php

namespace Database\Factories;

use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Address::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => 1,
            'label' => $this->faker->word,
            'address' => $this->faker->address,
            'apartment' => $this->faker->secondaryAddress,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'population' => $this->faker->city,
            'postal_code' => $this->faker->postcode,
            'province' => $this->faker->state,
        ];
    }
}
