<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Branch;
use App\Models\DiningTable;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiningTableFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DiningTable::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // 1. Busca una sucursal activa aleatoria. Si no existe, la crea.
        $branch = Branch::where('status', Status::ACTIVE)->inRandomOrder()->first();

        // 2. Busca una zona activa que pertenezca a la sucursal anterior. Si no existe, la crea.
        $zone = Zone::where('branch_id', $branch->id)
                    ->where('status', Status::ACTIVE)
                    ->inRandomOrder()
                    ->first();

        if (!$zone) {
            $zone = Zone::factory()->create();
        }

        return [
            'zone_id' => $zone->id,
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'description' => $this->faker->sentence,
            'table_number' => $this->faker->unique()->randomNumber(3),
            'maximum_capacity' => $this->faker->numberBetween(2, 10),
            'minimum_capacity' => $this->faker->numberBetween(1, 5),
            'join' => $this->faker->boolean(), // 'join' suena a un valor booleano, esto es más semántico.
        ];
    }
}
