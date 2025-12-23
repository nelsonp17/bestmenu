<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Tenant;
use App\Models\MenuFood;
use App\Models\MenuFoodMain;
use App\Models\MenuFoodSalad;
use App\Models\MenuFoodDrink;
use App\Models\MenuFoodStarter;
use App\Models\MenuFoodDessert;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MenuFoodTest extends TestCase
{

    /** @test */
    public function it_retrieves_menus_with_relations_and_status_5()
    {
        // 1. Create a tenant
        $tenant = Tenant::first();

        // 3. Run the query
        $menus = $tenant->run(function () {
            return MenuFood::query()
                ->where(function ($query) {
                    $query->has('salads')
                        ->orHas('starters')
                        ->orHas('mains')
                        ->orHas('drinks')
                        ->orHas('desserts');
                })
                ->where('status', 5)
                ->with(['salads', 'starters', 'mains', 'drinks', 'desserts', 'tax'])
                ->get();
        });

        var_dump($menus->all());

        foreach ($menus as $menu) {
            $this->assertEquals(5, $menu->status);
            $this->assertTrue(
                $menu->salads->count() > 0 ||
                $menu->starters->count() > 0 ||
                $menu->mains->count() > 0 ||
                $menu->drinks->count() > 0 ||
                $menu->desserts->count() > 0
            );
        }
    }
}
