<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use App\Models\MenuFoodDrinkInclude;
use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodDrink;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodDrinkRequest;

class MenuFoodDrinkService
{
    public $menuFoodDrink;
    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    public function sync(MenuFood $menuFood): void
    {
        $menuFood->loadMissing('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer');
        $this->controller->syncMenu($menuFood);
    }
    protected $menuFoodDrinkFilter = [
        'menu_food_id',
        'name',
        'price',
        'status',
        'food_prep',
        'prepared_by',
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request, MenuFood $menuFood)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            return MenuFoodDrink::with('menuFood')->where(['menu_food_id' => $menuFood->id])->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->menuFoodDrinkFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(MenuFoodDrinkRequest $request, MenuFood $menuFood)
    {
        try {
            $store = MenuFoodDrink::create($request->validated() + ['menu_food_id' => $menuFood->id]);
            $this->sync($menuFood);

            $all = MenuFoodDrink::where(["menu_food_id" => $menuFood->id, 'status' => 5])->count();
            if($all == 1){
                $include = MenuFoodDrinkInclude::firstOrCreate(
                    ['menu_food_id' => $menuFood->id],
                    ['include' => 1]
                );
                $this->controller->syncDrinkStarter($include);
            }


            return $store;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(MenuFoodDrinkRequest $request, MenuFood $menuFood, MenuFoodDrink $menuFoodDrink)
    {
        try {
            if ($menuFood->id == $menuFoodDrink->menu_food_id) {
                $update = tap($menuFoodDrink)->update($request->validated());
                $this->sync($menuFood);
                return $update;
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(MenuFood $menuFood, MenuFoodDrink $menuFoodDrink)
    {
        try {
            if ($menuFood->id == $menuFoodDrink->menu_food_id) {
                $menuFoodDrink->delete();

                // Lógica de ajuste del contador de bebidas incluidas.
                $remainingActiveDrinks = MenuFoodDrink::where('menu_food_id', $menuFood->id)
                                                      ->where('status', \App\Enums\Status::ACTIVE)
                                                      ->count();

                $includeSetting = MenuFoodDrinkInclude::where('menu_food_id', $menuFood->id)->first();

                // Si existe una configuración y el número de bebidas a incluir es ahora
                // mayor que el total de bebidas disponibles, se ajusta el contador.
                if ($includeSetting && $includeSetting->include > $remainingActiveDrinks) {
                    $includeSetting->update(['include' => $remainingActiveDrinks]);
                }

                $this->sync($menuFood);
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(MenuFood $menuFood, MenuFoodDrink $menuFoodDrink)
    {
        try {
            if ($menuFood->id == $menuFoodDrink->menu_food_id) {
                return $menuFoodDrink;
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
