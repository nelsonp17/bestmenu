<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodMain;
use App\Services\MenuFoodMainService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodMainRequest;
use App\Http\Resources\MenuFoodMainResource;

use \Illuminate\Http\Response;
use \Illuminate\Contracts\Foundation\Application;
use \Illuminate\Contracts\Routing\ResponseFactory;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuFoodMainController extends AdminController
{
    public MenuFoodMainService $menuFoodMainService;

    public function __construct(MenuFoodMainService $menuFoodMainService)
    {
        parent::__construct();
        $this->menuFoodMainService = $menuFoodMainService;
//        $this->middleware(['permission:menu-foods_show'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, MenuFood $menuFood) : Response | AnonymousResourceCollection | Application | ResponseFactory
    {
        try {
            return MenuFoodMainResource::collection($this->menuFoodMainService->list($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function store(MenuFoodMainRequest $request, MenuFood $menuFood) : MenuFoodMainResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodMainResource($this->menuFoodMainService->store($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(MenuFoodMainRequest $request, MenuFood $menuFood, MenuFoodMain $menuFoodMain) : MenuFoodMainResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodMainResource($this->menuFoodMainService->update($request, $menuFood, $menuFoodMain));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(MenuFood $menuFood, MenuFoodMain $menuFoodMain) : MenuFoodMainResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodMainResource($this->menuFoodMainService->show($menuFood, $menuFoodMain));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(MenuFood $menuFood, MenuFoodMain $menuFoodMain) : Response | Application | ResponseFactory
    {
        try {
            $this->menuFoodMainService->destroy($menuFood, $menuFoodMain);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
