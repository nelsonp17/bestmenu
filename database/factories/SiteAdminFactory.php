<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\SiteAdmin;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteAdminFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SiteAdmin::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Obtenemos los IDs existentes para mejorar el rendimiento.
        $branches = Branch::pluck('id')->toArray();

        return [
            'config'    => json_encode(['key' => 'value']),
            'branch_id' => $this->faker->randomElement($branches),
        ];
    }
}
