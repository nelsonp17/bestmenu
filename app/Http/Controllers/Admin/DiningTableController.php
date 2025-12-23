<?php

namespace App\Http\Controllers\Admin;


use App\Http\Requests\ChangeImageRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DiningTableRequest;
use App\Models\DiningTable;
use App\Models\Stool;

class DiningTableController extends AdminController
{
    private \App\Http\Controllers\Table\DiningTableController $controller;

    public function __construct()
    {
        parent::__construct();
        $this->controller = new \App\Http\Controllers\Table\DiningTableController();
//        $this->middleware(['permission:dining-tables'])->only('export');
//        $this->middleware(['permission:dining_tables_create'])->only('store');
//        $this->middleware(['permission:dining_tables_edit'])->only('update');
//        $this->middleware(['permission:dining_tables_delete'])->only('destroy');
//        $this->middleware(['permission:dining_tables_show'])->only('show');
    }

    public function mobileIndex(string $diningTable)
    {
        $diningTableApp = \App\Models\Mobile\DiningTable::find($diningTable);
        if (!$diningTableApp) {
            return null;
        }
        return $diningTableApp;
    }


    public function index(PaginateRequest $request)
    {
        return $this->controller->index($request);
    }


    public function store(DiningTableRequest $request)
    {
        return $this->controller->store($request);
    }

    public function show($diningTable)
    {
        $diningTable = DiningTable::find($diningTable);
        return $this->controller->show($diningTable);
    }

    public function update(DiningTableRequest $request, DiningTable $diningTable)
    {
        return $this->controller->update($request, $diningTable);
    }

    public function destroy(DiningTable $diningTable)
    {
        return $this->controller->destroy($diningTable);
    }

    public function export(PaginateRequest $request)
    {
        return $this->controller->exportExcel($request, 'Dining-Table.xlsx');
    }

    public function changeImage(ChangeImageRequest $request, DiningTable $diningTable)
    {
        return $this->controller->changeImage($request, $diningTable);
    }
}
