<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodSalad;
use App\Services\MenuFoodSaladService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodSaladRequest;
use App\Http\Resources\MenuFoodSaladResource;

use \Illuminate\Http\Response;
use \Illuminate\Contracts\Foundation\Application;
use \Illuminate\Contracts\Routing\ResponseFactory;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuFoodSaladController extends AdminController
{
    public MenuFoodSaladService $menuFoodSaladService;

    public function __construct(MenuFoodSaladService $menuFoodSaladService)
    {
        parent::__construct();
        $this->menuFoodSaladService = $menuFoodSaladService;
//        $this->middleware(['permission:menu-foods_show'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, MenuFood $menuFood) : Response | AnonymousResourceCollection | Application | ResponseFactory
    {
        try {
            return MenuFoodSaladResource::collection($this->menuFoodSaladService->list($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(MenuFoodSaladRequest $request, MenuFood $menuFood)
    {
        try {
            return new MenuFoodSaladResource($this->menuFoodSaladService->store($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(MenuFoodSaladRequest $request, MenuFood $menuFood, MenuFoodSalad $menuFoodSalad)
    {
        try {
            return new MenuFoodSaladResource($this->menuFoodSaladService->update($request, $menuFood, $menuFoodSalad));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function show(MenuFood $menuFood, MenuFoodSalad $menuFoodSalad) : MenuFoodSaladResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodSaladResource($this->menuFoodSaladService->show($menuFood, $menuFoodSalad));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(MenuFood $menuFood, MenuFoodSalad $menuFoodSalad) : Response | Application | ResponseFactory
    {
        try {
            $this->menuFoodSaladService->destroy($menuFood, $menuFoodSalad);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
