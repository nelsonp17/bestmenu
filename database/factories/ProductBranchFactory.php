<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Item;
use App\Models\MenuFood;
use App\Models\ProductBranch;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductBranchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ProductBranch::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Obtenemos los IDs existentes para mejorar el rendimiento.
        $menuFoods = MenuFood::pluck('id')->toArray();
        $items = Item::pluck('id')->toArray();
        $branches = Branch::pluck('id')->toArray();

        return [
            'menu' => $this->faker->randomElement($menuFoods),
            'item'      => $this->faker->randomElement($items),
            'branch_id'    => $this->faker->randomElement($branches),
        ];
    }
}
