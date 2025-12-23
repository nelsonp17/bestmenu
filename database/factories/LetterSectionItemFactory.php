<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\LetterSection;
use App\Models\LetterSectionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterSectionItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = LetterSectionItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $items = Item::where('status', 5)->pluck('id')->toArray();
        $letterSection = LetterSection::where('status', 'ACTIVE')->pluck('id')->toArray();
        return [
            'item_id' => $this->faker->randomElement($items),
            'letter_section_id' => $this->faker->randomElement($letterSection),
        ];
    }
}
