<?php

namespace App\Http\Controllers\Admin;


use App\Http\Requests\ChangeImageRequest;
use App\Models\DiningTable;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DiningTableRequest;
use App\Http\Requests\StoolRequest;
use App\Http\Resources\DiningTableResource;
use App\Models\Stool;

class StoolsController extends AdminController
{
    private \App\Http\Controllers\Table\StoolsController $controller;

    public function __construct()
    {
        parent::__construct();
        $this->controller = new \App\Http\Controllers\Table\StoolsController();
//        $this->middleware(['permission:dining-tables'])->only('export');
//        $this->middleware(['permission:dining_tables_create'])->only('store');
//        $this->middleware(['permission:dining_tables_edit'])->only('update');
//        $this->middleware(['permission:dining_tables_delete'])->only('destroy');
//        $this->middleware(['permission:dining_tables_show'])->only('show');
    }

    public function mobileIndex(string $stool)
    {
        $stoolApp = \App\Models\Mobile\Stool::find($stool);
        if (!$stoolApp) {
            return null;
        }
        return $stoolApp;
    }


    public function index(PaginateRequest $request)
    {
        return $this->controller->index($request);
    }


    public function store(StoolRequest $request)
    {
        return $this->controller->store($request);
    }

    public function show($stool)
    {
        $stool = Stool::find($stool);
        return $this->controller->show($stool);
    }

    public function update(StoolRequest $request, Stool $stool)
    {
        return $this->controller->update($request, $stool);
    }

    public function destroy(Stool $stool)
    {
        return $this->controller->destroy($stool);
    }

    public function export(PaginateRequest $request)
    {
        return $this->controller->exportExcel($request, 'Dining-Table.xlsx');
    }

    public function changeImage(ChangeImageRequest $request, Stool $stool)
    {
        return $this->controller->changeImage($request, $stool);
    }
}
