<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodDessert;
use App\Services\MenuFoodDessertService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodDessertRequest;
use App\Http\Resources\MenuFoodDessertResource;

use \Illuminate\Http\Response;
use \Illuminate\Contracts\Foundation\Application;
use \Illuminate\Contracts\Routing\ResponseFactory;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuFoodDessertController extends AdminController
{
    public MenuFoodDessertService $menuFoodDessertService;

    public function __construct(MenuFoodDessertService $menuFoodDessertService)
    {
        parent::__construct();
        $this->menuFoodDessertService = $menuFoodDessertService;
//        $this->middleware(['permission:menu-foods_show'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, MenuFood $menuFood) : Response | AnonymousResourceCollection | Application | ResponseFactory
    {
        try {
            return MenuFoodDessertResource::collection($this->menuFoodDessertService->list($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function store(MenuFoodDessertRequest $request, MenuFood $menuFood) : MenuFoodDessertResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodDessertResource($this->menuFoodDessertService->store($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(MenuFoodDessertRequest $request, MenuFood $menuFood, MenuFoodDessert $menuFoodDessert) : MenuFoodDessertResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodDessertResource($this->menuFoodDessertService->update($request, $menuFood, $menuFoodDessert));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function show(MenuFood $menuFood, MenuFoodDessert $menuFoodDessert) : MenuFoodDessertResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodDessertResource($this->menuFoodDessertService->show($menuFood, $menuFoodDessert));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(MenuFood $menuFood, MenuFoodDessert $menuFoodDessert) : Response | Application | ResponseFactory
    {
        try {
            $this->menuFoodDessertService->destroy($menuFood, $menuFoodDessert);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
