<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodSalad;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodSaladRequest;

class MenuFoodSaladService
{
    public $menuFoodSalad;
    protected $menuFoodSaladFilter = [
        'menu_food_id',
        'name',
        'price',
        'status',
        'food_prep',
        'prepared_by',
    ];

    public SyncController $controller;
    public function __construct()
    {
        $this->controller = new SyncController();
//        $this->middleware(['permission:menu-foods'])->only( 'export', 'changeImage');
//        $this->middleware(['permission:menu-foods_create'])->only('store');
//        $this->middleware(['permission:menu-foods_edit'])->only('update');
//        $this->middleware(['permission:menu-foods_delete'])->only('destroy');
//        $this->middleware(['permission:menu-foods_show'])->only('show');
    }

    public function sync(MenuFood $menuFood): void
    {
        $menuFood->loadMissing('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer');
        $this->controller->syncMenu($menuFood);
    }

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request, MenuFood $menuFood)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            return MenuFoodSalad::with('menuFood')->where(['menu_food_id' => $menuFood->id])->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->menuFoodSaladFilter)) {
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
    public function store(MenuFoodSaladRequest $request, MenuFood $menuFood)
    {
        try {
            $menuFoodSalad = MenuFoodSalad::create($request->validated() + ['menu_food_id' => $menuFood->id]);
            $this->sync($menuFood);
            return $menuFoodSalad;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(MenuFoodSaladRequest $request, MenuFood $menuFood, MenuFoodSalad $menuFoodSalad)
    {
        try {
            if ($menuFood->id == $menuFoodSalad->menu_food_id) {
                $update = tap($menuFoodSalad)->update($request->validated());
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
    public function destroy(MenuFood $menuFood, MenuFoodSalad $menuFoodSalad)
    {
        try {
            if ($menuFood->id == $menuFoodSalad->menu_food_id) {
                $menuFoodSalad->delete();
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
    public function show(MenuFood $menuFood, MenuFoodSalad $menuFoodSalad)
    {
        try {
            if ($menuFood->id == $menuFoodSalad->menu_food_id) {
                return $menuFoodSalad;
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
