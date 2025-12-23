<?php

namespace App\Http\Controllers\Admin;

use App\Models\TenantUser;
use App\Models\Address;
use App\Http\Requests\CustomerAddressRequest;
use App\Http\Requests\PaginateRequest;

class CustomerAddressController extends AdminController
{
    private AdministratorAddressController $controller;

    public function __construct()
    {
        parent::__construct();
        $this->controller = new AdministratorAddressController();
//        $this->middleware(['permission:customers_show'])->only('index', 'store', 'update', 'destroy', 'show');
    }

    public function index(PaginateRequest $request, TenantUser $customer)
    {
        return $this->controller->index($request, $customer);
    }

    public function store(CustomerAddressRequest $request, int $customer)
    {
        $customer = TenantUser::find($customer);
        $this->controller->user = $customer;
        $this->controller->request = $request;
        return $this->controller->tryCatch(function () {
            $this->controller->row = $this->controller->storeLogic();
            return $this->controller->resource();
        });
    }

    public function update(CustomerAddressRequest $request, TenantUser $customer, Address $address)
    {
        $this->controller->request = $request;
        $this->controller->row = $address;
        $this->controller->user = $customer;
        return $this->controller->tryCatch(function () {
            $this->controller->row = $this->controller->updateLogic();
            return $this->controller->resource();
        });
    }

    public function destroy(TenantUser $customer, Address $address)
    {
        return $this->controller->destroy($customer, $address);
    }

    public function show(TenantUser $customer, Address $address)
    {
        return $this->controller->show($customer, $address);
    }
}
