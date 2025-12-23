<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Branch;
use App\Models\Item;
use App\Models\MenuFood;
use App\Models\Offer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfferFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Offer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Decidimos aleatoriamente si la oferta es para un Item o un MenuFood.
        $branch = Branch::where('status', 5)->pluck('id')->toArray();
        $isForItem = $this->faker->boolean;

        $menu = null;
        $item = null;

        if($isForItem){
            $item = Item::factory()->create();
            $name = $item->name;
        }else{
            $menu = MenuFood::factory()->create();
            $name = $menu->name;
        }

        $now = Carbon::now();


        return [
            // Usaremos un nombre temporal que se sobrescribirá después.
            'name' => $name,
            'amount' => $this->faker->randomFloat(2, 10, 100),
            'branch_id' => $this->faker->randomElement($branch),
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'start_datetime' => $now->format('Y-m-d'),
            'end_datetime' => $now->addDays(30)->format('Y-m-d'),
            'discount' => $this->faker->randomFloat(1, 0, 8),

            'item_id' => $item,
            'menu_food_id' => $menu,
        ];
    }
}
