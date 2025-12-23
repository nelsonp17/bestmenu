<?php

namespace Database\Factories;

use App\Enums\Ask;
use App\Enums\ItemType;
use App\Enums\Status;
use App\Models\ItemAddon;
use App\Models\ItemAttribute;
use App\Models\ItemExtra;
use App\Models\ItemVariation;
use App\Models\LetterSectionItem;
use App\Models\ProductBranch;
use App\Models\Tax;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Item::class;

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
            'food_prep' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'prepared_by' => $this->faker->randomElement([Status::ACTIVE, Status::INACTIVE]),
            'is_main_image' => false,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Item $item) {
            // 1. Crea el LetterSectionItem relacionado
            LetterSectionItem::factory()->create([
                'item_id' => $item->id,
            ]);

            // 2. Crea el ProductBranch relacionado
            ProductBranch::factory()->create([
                'item' => $item->id, // Asumo que ProductBranch tiene item_id
                'menu' => null,
            ]);

            $random = $this->faker->randomElement([1,2,3,4,5,6]);
            if ($random == 1) {
                ItemAddon::factory()->create(['item_id' => $item->id]);
            }else if ($random == 3) {
                ItemExtra::factory()->create(['item_id' => $item->id]);
            }else if ($random == 4) {
                ItemVariation::factory()->create(['item_id' => $item->id]);
            }
        });
    }
}
