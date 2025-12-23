<?php

namespace App\Http\Controllers\Admin;


// CONTROLADOR DE SUPERADMIN PARA MANIPULAR COMPANY
class CompanyController extends \App\Http\Controllers\Universal\CompanyController
{

    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:settings'])->only('update', 'index', 'store', 'delete', 'saveSetting', 'companyCurrent', 'link');
//        $this->middleware(['permission:administrators'])->except('index', 'store', 'delete');
    }

}
