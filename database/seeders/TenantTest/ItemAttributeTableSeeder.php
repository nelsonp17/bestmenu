<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Status;
use App\Models\Branch;
use App\Models\ItemAttribute;
use Illuminate\Database\Seeder;

class ItemAttributeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public array $attributes = [
        'Size',
        'Quantity Choice',
        'Steak Size',
        'Steak Temperature',
        'Choose a filling',
        'Egg Variation'
    ];

    public function run()
    {
        $branches = Branch::all();
        foreach ($branches as $branch) {
            foreach ($this->attributes as $attribute) {
                ItemAttribute::create([
                    'name' => $attribute,
                    'branch_id' => $branch->id,
                    'status' => Status::ACTIVE,
                ]);
            }
        }
    }
}
