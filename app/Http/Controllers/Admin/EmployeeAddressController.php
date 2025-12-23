<?php

namespace App\Http\Controllers\Admin;

use App\Models\TenantUser;
use App\Models\Address;
use App\Http\Requests\EmployeeAddressRequest;
use App\Http\Requests\PaginateRequest;

class EmployeeAddressController extends AdminController
{

    private AdministratorAddressController $controller;

    public function __construct()
    {
        parent::__construct();
        $this->controller = new AdministratorAddressController();
//        $this->middleware(['permission:employees_show'])->only('index', 'store', 'update', 'destroy', 'show');
    }

    public function index(PaginateRequest $request, TenantUser $employee)
    {
        return $this->controller->index($request, $employee);
    }

    public function store(EmployeeAddressRequest $request, TenantUser $employee)
    {
        $this->controller->user = $employee;
        $this->controller->request = $request;
        return $this->controller->tryCatch(function () {
            $this->controller->row = $this->controller->storeLogic();
            return $this->controller->resource();
        });
    }

    public function update(EmployeeAddressRequest $request, TenantUser $employee, Address $address)
    {
        $this->controller->request = $request;
        $this->controller->row = $address;
        $this->controller->user = $employee;
        return $this->controller->tryCatch(function () {
            $this->controller->row = $this->controller->updateLogic();
            return $this->controller->resource();
        });
    }

    public function destroy(TenantUser $employee, Address $address)
    {
        return $this->controller->destroy($employee, $address);
    }

    public function show(TenantUser $employee, Address $address)
    {
        return $this->controller->show($employee, $address);
    }
}
