<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\MenuFood;
use App\Models\MenuFoodDrink;
use App\Services\MenuFoodDrinkService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\MenuFoodDrinkRequest;
use App\Http\Resources\MenuFoodDrinkResource;

use \Illuminate\Http\Response;
use \Illuminate\Contracts\Foundation\Application;
use \Illuminate\Contracts\Routing\ResponseFactory;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuFoodDrinkController extends AdminController
{
    public MenuFoodDrinkService $menuFoodDrinkService;

    public function __construct(MenuFoodDrinkService $menuFoodDrinkService)
    {
        parent::__construct();
        $this->menuFoodDrinkService = $menuFoodDrinkService;
//        $this->middleware(['permission:menu-foods_show'])->only('index', 'show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, MenuFood $menuFood) : Response | AnonymousResourceCollection | Application | ResponseFactory
    {
        try {
            return MenuFoodDrinkResource::collection($this->menuFoodDrinkService->list($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(MenuFoodDrinkRequest $request, MenuFood $menuFood) : MenuFoodDrinkResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodDrinkResource($this->menuFoodDrinkService->store($request, $menuFood));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(MenuFoodDrinkRequest $request, MenuFood $menuFood, MenuFoodDrink $menuFoodDrink)
    {
        try {
            $reg = $this->menuFoodDrinkService->update($request, $menuFood, $menuFoodDrink);
            $reg->currency_price = $reg->price;
            $reg->flat_price = $reg->price;
            $reg->convert_price = $reg->price;
            $reg->menu_food = optional($reg->price)->name;
//            $reg = [
//                'id'             => $this->id,
//                'menu_food_id'   => $this->menu_food_id,
//                'name'           => $this->name,
//                'price'          => $this->price,
//                "food_prep"      => $this->food_prep,
//                "prepared_by"    => $this->prepared_by,
//                'currency_price' => AppLibrary::currencyAmountFormat($this->price),
//                'flat_price'     => AppLibrary::flatAmountFormat($this->price),
//                'convert_price'  => AppLibrary::convertAmountFormat($this->price),
//                'status'         => $this->status,
//                "menu_food"      => optional($this->menuFood)->name,
//            ];
            return response()->json(['data' => $reg]);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function show(MenuFood $menuFood, MenuFoodDrink $menuFoodDrink) : MenuFoodDrinkResource | Response | Application | ResponseFactory
    {
        try {
            return new MenuFoodDrinkResource($this->menuFoodDrinkService->show($menuFood, $menuFoodDrink));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(MenuFood $menuFood, MenuFoodDrink $menuFoodDrink) : Response | Application | ResponseFactory
    {
        try {
            $this->menuFoodDrinkService->destroy($menuFood, $menuFoodDrink);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
