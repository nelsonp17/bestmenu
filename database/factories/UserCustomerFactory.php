<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\UserCustomer;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserCustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = UserCustomer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name'         => "Test_ " . $this->faker->name(),
            'email'        => $this->faker->unique()->safeEmail(),
            'nif'          => $this->faker->numerify('########').strtoupper($this->faker->randomLetter()),
            'phone'        => $this->faker->phoneNumber(),
            'address'      => $this->faker->streetAddress(),
            'zip_code'     => $this->faker->postcode(),
            'country_code' => $this->faker->countryCode(),
            'is_mobile'    => $this->faker->boolean(),

            'city_id'      => 120471,
            'cod_state'    => 15441,
            'cod_country'  => 782,
        ];
    }
}
