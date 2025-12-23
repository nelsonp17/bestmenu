<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemAddon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemAddonFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ItemAddon::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // 1. Obtener todos los IDs de ítems activos.
        $activeItemIds = Item::where('status', 5)->pluck('id')->toArray();

        // 2. Asegurarse de que hay al menos dos ítems para crear una relación.
        if (count($activeItemIds) < 2) {
            // En lugar de lanzar una excepción, que puede detener los seeders,
            // es mejor devolver un estado inválido que el factory ignorará.
            // O simplemente lanzar la excepción si es un requisito estricto.
            throw new \Exception('Error: Se necesitan al menos 2 ítems activos para crear un ItemAddon.');
        }

        // 3. Seleccionar dos IDs únicos de forma eficiente.
        $selectedIds = $this->faker->randomElements($activeItemIds, 2, false);

        return [
            'item_id' => $selectedIds[0],
            'addon_item_id' => $selectedIds[1],
            'addon_item_variation' => '{}',
        ];
    }
}
