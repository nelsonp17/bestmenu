<?php

namespace Database\Factories;

use App\Enums\Ask;
use App\Enums\ItemType;
use App\Enums\Status;
use App\Models\MenuFoodDessert;
use App\Models\MenuFoodDrink;
use App\Models\MenuFoodMain;
use App\Models\MenuFoodSalad;
use App\Models\MenuFoodStarter;
use App\Models\ProductBranch;
use App\Models\Tax;
use App\Models\MenuFood;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFoodFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MenuFood::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $taxIds = Tax::where('status', true)->pluck('id')->toArray();
        $name = implode(' ', $this->faker->unique()->words(5));
        return [
            'tax_id' => $this->faker->randomElement($taxIds),
            'name' => $name,
            'slug' => $this->faker->slug,
            'caution' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 1, 100),
            'status' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'order' => 1,
            'is_featured' => false,
            'food_prep' => 1,
            'prepared_by' => null,
            'is_main_image' => false,
        ];
    }

    /**
     * Configura el estado del modelo.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterCreating(function (MenuFood $menuFood) {
            // 1. Crea el ProductBranch relacionado
            ProductBranch::factory()->create([
                'menu' => $menuFood->id, // Asumo que ProductBranch tiene menu_food_id
                'item' => null,
            ]);
//
            $random = $this->faker->randomElement([1,2,3,4,5,6]);
            if ($random == 1) {
                MenuFoodDessert::factory()->create(['menu_food_id' => $menuFood->id]);
            }else if ($random == 2) {
                MenuFoodDrink::factory()->create(['menu_food_id' => $menuFood->id]);
            }else if ($random == 3) {
                MenuFoodMain::factory()->create(['menu_food_id' => $menuFood->id]);
            }else if ($random == 4) {
                MenuFoodSalad::factory()->create(['menu_food_id' => $menuFood->id]);
            }else if ($random == 5) {
                MenuFoodStarter::factory()->create(['menu_food_id' => $menuFood->id]);
            }else{}
        });
    }
}
