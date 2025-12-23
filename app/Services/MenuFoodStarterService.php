<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use App\Models\MenuFoodStarterInclude;
use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodStarter;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodStarterRequest;

class MenuFoodStarterService
{
    public $menuFoodStarter;
    public function __construct()
    {
        $this->controller = new SyncController();
    }

    public function sync(MenuFood $menuFood): void
    {
        $menuFood->loadMissing('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer');
        $this->controller->syncMenu($menuFood);
    }
    protected $menuFoodStarterFilter = [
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

            return MenuFoodStarter::with('menuFood')->where(['menu_food_id' => $menuFood->id])->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->menuFoodStarterFilter)) {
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
    public function store(MenuFoodStarterRequest $request, MenuFood $menuFood)
    {
        try {
            $store = MenuFoodStarter::create($request->validated() + ['menu_food_id' => $menuFood->id]);

            $all = MenuFoodStarter::where(["menu_food_id" => $menuFood->id, 'status' => 5])->count();
            if($all == 1){
                $include = MenuFoodStarterInclude::firstOrCreate(
                    ['menu_food_id' => $menuFood->id],
                    ['include' => 1]
                );
                $this->controller->syncIncludeStarter($include);
            }

            $this->sync($menuFood);
            return $store;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(MenuFoodStarterRequest $request, MenuFood $menuFood, MenuFoodStarter $menuFoodStarter)
    {
        try {
            if ($menuFood->id == $menuFoodStarter->menu_food_id) {
                $update = tap($menuFoodStarter)->update($request->validated());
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
    public function destroy(MenuFood $menuFood, MenuFoodStarter $menuFoodStarter)
    {
        try {
            if ($menuFood->id == $menuFoodStarter->menu_food_id) {
                $menuFoodStarter->delete();

                // Lógica de ajuste del contador de bebidas incluidas.
                $remainingActiveDrinks = MenuFoodStarter::where('menu_food_id', $menuFood->id)
                                                      ->where('status', \App\Enums\Status::ACTIVE)
                                                      ->count();

                $includeSetting = MenuFoodStarterInclude::where('menu_food_id', $menuFood->id)->first();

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
    public function show(MenuFood $menuFood, MenuFoodStarter $menuFoodStarter)
    {
        try {
            if ($menuFood->id == $menuFoodStarter->menu_food_id) {
                return $menuFoodStarter;
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
