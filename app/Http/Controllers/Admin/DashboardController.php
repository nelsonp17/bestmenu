<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Libraries\AppLibrary;
use App\Services\DashboardService;
use App\Http\Resources\MenuFoodResource;
use Illuminate\Http\Request;
use App\Http\Resources\SalesSummaryResource;
use App\Http\Resources\CustomerStatesResource;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

// use App\Http\Resources\OrderStatisticsResource;

class DashboardController extends AdminController
{
    private DashboardService $dashboardService;
    private MenuFoodController $menuFoodController;
    private ItemController $itemController;

    public function __construct(DashboardService $dashboardService)
    {
        parent::__construct();
        $this->dashboardService = $dashboardService;
        $this->itemController   = new ItemController();
        $this->menuFoodController = new MenuFoodController();
//        $this->middleware(['permission:dashboard'])->only(
//            'orderStatistics',
//            'orderSummary',
//            'featuredMenuFoods',
//            'mostPopularMenuFoods',
//            'featuredItems',
//            'mostPopularItems',
//            'topCustomers',
//            'totalSales',
//            'salesSummary',
//            'customerStates',
//            'totalOrders',
//            'totalCustomers',
//            'totalMenuItems',
//            'totalMenuFoods'
//        );
    }

    public function totalSales(Request $request): \Illuminate\Http\Response | array | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
//            return ['data' => ['total_sales' => AppLibrary::currencyAmountFormat($this->dashboardService->totalSales($request))]];
            return ['data' => ['total_sales' => 0]];
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function totalOrders(Request $request): \Illuminate\Http\Response | array | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {

            return ['data' => ['total_orders' => $this->dashboardService->totalOrders($request)]];
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function totalCustomers(Request $request): \Illuminate\Http\Response | array | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return ['data' => ['total_customers' => $this->dashboardService->totalCustomers($request)]];
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function totalMenuItems(Request $request): \Illuminate\Http\Response | array | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return ['data' => ['total_menu_items' => $this->dashboardService->totalMenuItems($request)]];
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function totalMenuFoods(Request $request): \Illuminate\Http\Response | array | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return ['data' => ['total_menu_foods' => $this->dashboardService->totalMenuFoods($request)]];
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function salesSummary(
        Request $request
    ): \Illuminate\Http\Response | SalesSummaryResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            return new SalesSummaryResource($this->dashboardService->salesSummary($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function customerStates(
        Request $request
    ): \Illuminate\Http\Response | CustomerStatesResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            return new CustomerStatesResource($this->dashboardService->customerStates($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }



    public function mostPopularItems()
    {
        try {
            return response()->json(['data' => []]);
//            return ItemResource::collection($this->itemController->mostPopularItems());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function mostPopularMenuFoods()
    {
        try {
            return MenuFoodResource::collection($this->menuFoodController->mostPopularMenuFoods());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        } catch (HttpExceptionInterface $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
