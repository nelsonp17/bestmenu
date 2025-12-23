<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodStarter;
use App\Services\MenuFoodStarterService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodStarterRequest;
use App\Http\Resources\MenuFoodStarterResource;

use \Illuminate\Http\Response;
use \Illuminate\Contracts\Foundation\Application;
use \Illuminate\Contracts\Routing\ResponseFactory;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuFoodStarterController extends AdminController
{
    public MenuFoodStarterService $menuFoodStarterService;

    public function __construct(MenuFoodStarterService $menuFoodStarterService)
    {
        parent::__construct();
        $this->menuFoodStarterService = $menuFoodStarterService;
//        $this->middleware(['permission:menu-foods_show'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, MenuFood $menuFood) : Response | AnonymousResourceCollection | Application | ResponseFactory
    {
        try {
            return MenuFoodStarterResource::collection($this->menuFoodStarterService->list($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(MenuFoodStarterRequest $request, MenuFood $menuFood) : MenuFoodStarterResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodStarterResource($this->menuFoodStarterService->store($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(MenuFoodStarterRequest $request, MenuFood $menuFood, MenuFoodStarter $menuFoodStarter) : MenuFoodStarterResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodStarterResource($this->menuFoodStarterService->update($request, $menuFood, $menuFoodStarter));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function show(MenuFood $menuFood, MenuFoodStarter $menuFoodStarter) : MenuFoodStarterResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodStarterResource($this->menuFoodStarterService->show($menuFood, $menuFoodStarter));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(MenuFood $menuFood, MenuFoodStarter $menuFoodStarter) : Response | Application | ResponseFactory
    {
        try {
            $this->menuFoodStarterService->destroy($menuFood, $menuFoodStarter);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
