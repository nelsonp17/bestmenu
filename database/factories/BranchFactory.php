<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Branch::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->company,
            'email' => $this->faker->unique()->companyEmail,
            'phone' => $this->faker->phoneNumber,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'zip_code' => $this->faker->postcode,
            'address' => $this->faker->address,
            'cod_state' => 15415,
            'cod_country' => 782,
            'city_id' => 116240,
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
        ];
    }
}
