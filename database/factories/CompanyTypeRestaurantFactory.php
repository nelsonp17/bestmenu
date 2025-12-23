<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Branch;
use App\Models\CompanyTypeRestaurant;
use App\Models\TypeRestaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyTypeRestaurantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = CompanyTypeRestaurant::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
//        $branches = Branch::where('status', 5)->pluck('id')->toArray();
        $typeRestaurant = TypeRestaurant::where('status', true)->pluck('id')->toArray();

        return [
            'type_restaurant_id' => $this->faker->randomElement($typeRestaurant),
//            'branch_id' => $this->faker->randomElement($branches),
        ];
    }
}
