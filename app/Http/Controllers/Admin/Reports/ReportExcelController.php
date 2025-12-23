<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Exports\ArticlesReportExport;
use App\Exports\ItemExport;
use App\Exports\MenuExport;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\MenuFoodController;
use App\Http\Resources\ArticlesReportResource;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\PaginateRequest;

class ReportExcelController extends CrudAbstract
{
    private ItemController $itemController;
    private MenuFoodController $menuFoodController;


    public function __construct()
    {
        parent::__construct();
        $this->itemController = new ItemController();
        $this->menuFoodController = new MenuFoodController();
    }

    // exporta a EXCEL los articulos (carta y menu)
    public function articles(Request $request)
    {
        $keys = ['paginate', 'page', 'per_page', 'order_column', 'name', 'from_date', 'to_date'];

        $itemRequest = [];
        $menuRequest = [];

        function getRequest($keys, $request): array
        {
            $requests = [];
            foreach ([0, 1] as $key) {
                $requests[$key] = [];
                foreach ($keys as $key2) {
                    $str_tmp = $request->input($key2, "null,null");
                    $array_tmp = explode(",", $str_tmp);
                    if(empty($array_tmp[$key]) || $array_tmp[$key]==="null"){
                        continue;
                    }
                    $requests[$key][$key2] = $array_tmp[$key];
                }
            }

            $itemRequest = $requests[0];
            $menuRequest = $requests[1];

            return [$itemRequest, $menuRequest];
        }

        if ($request->input("name")){
            [$itemRequest, $menuRequest] = getRequest($keys, $request);
        }else if ($request->input("from_data")){
            $keys = ['order_column', 'name', 'from_date', 'to_date'];
            [$itemRequest, $menuRequest] = getRequest($keys, $request);
        }

        $itemRequest = new PaginateRequest($itemRequest);
        $menuRequest = new PaginateRequest($menuRequest);

        $itemReport = $this->itemController->itemReport($itemRequest);
        $menuReport = $this->menuFoodController->menuFoodReport($menuRequest);

        return $this->tryCatch(function () use ($menuReport, $itemReport) {
            //return Excel::download(new ArticlesReportExport($itemReport,$menuReport), 'Articles-Report.xlsx');
            $content = Excel::raw(new ArticlesReportExport($itemReport,$menuReport), \Maatwebsite\Excel\Excel::XLSX);
            $file="Articles-Report.xlsx";

            return response($content)
                ->header('Content-type', 'application/excel')
                ->header("Content-Disposition","attachment; filename=$file");
        });
    }


    public function itemTable(PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            $items = $this->itemController->itemExport($request);
            return Excel::download(new ItemExport($items), 'Item.xlsx');
        });
    }

    public function menuTable(PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            $items = $this->menuFoodController->menuExport($request);

            // Obtener configuraciones de categorías desde la petición
            $menuCategories = null;
            if ($request->has('menu_categories')) {
                $menuCategories = $request->input('menu_categories');
            }

            return Excel::download(new MenuExport($items, $menuCategories), 'Menu.xlsx');
        });
    }


    public function items(PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            return ArticlesReportResource::collection( $this->itemController->itemReport($request) );
        });
    }

    public function menu(PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            return ArticlesReportResource::collection( $this->menuFoodController->menuFoodReport($request) );
        });
//        try {
//            return ArticlesReportResource::collection( $this->menuFoodService->menuFoodReport($request) );
//        } catch (Exception $exception) {
//            return response(['status' => false, 'message' => $exception->getMessage()], 422);
//        }
    }

    public function listLogic()
    {
        // TODO: Implement listLogic() method.
    }

    public function storeLogic()
    {
        // TODO: Implement storeLogic() method.
    }
}
