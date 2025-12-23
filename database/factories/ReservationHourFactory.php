<?php

namespace Database\Factories;

use App\Models\OpeningHour;
use App\Models\ReservationHour;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationHourFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ReservationHour::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Obtenemos los IDs existentes para mejorar el rendimiento.
        $openingHours = OpeningHour::pluck('id')->toArray();

        return [
            'is_active'         => $this->faker->boolean,
            'day_of_week'       => $this->faker->dayOfWeek,
            'reservation_times' => json_encode([['start' => '10:00', 'end' => '11:00']]),
            'expiration_time'   => $this->faker->randomNumber(2),
            'opening_hour_id'   => $this->faker->randomElement($openingHours),
        ];
    }
}
