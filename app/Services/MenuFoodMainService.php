<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodMain;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodMainRequest;

class MenuFoodMainService
{
    public $menuFoodMain;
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
    protected $menuFoodMainFilter = [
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

            return MenuFoodMain::with('menuFood')->where(['menu_food_id' => $menuFood->id])->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->menuFoodMainFilter)) {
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
    public function store(MenuFoodMainRequest $request, MenuFood $menuFood)
    {
        try {
            $store = MenuFoodMain::create($request->validated() + ['menu_food_id' => $menuFood->id]);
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
    public function update(MenuFoodMainRequest $request, MenuFood $menuFood, MenuFoodMain $menuFoodMain)
    {
        try {
            if ($menuFood->id == $menuFoodMain->menu_food_id) {
                $update = tap($menuFoodMain)->update($request->validated());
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
    public function destroy(MenuFood $menuFood, MenuFoodMain $menuFoodMain)
    {
        try {
            if ($menuFood->id == $menuFoodMain->menu_food_id) {
                $menuFoodMain->delete();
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
    public function show(MenuFood $menuFood, MenuFoodMain $menuFoodMain)
    {
        try {
            if ($menuFood->id == $menuFoodMain->menu_food_id) {
                return $menuFoodMain;
            } else {
                throw new Exception(trans('all.menu_food_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
