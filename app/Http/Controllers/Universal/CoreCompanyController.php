<?php

namespace App\Http\Controllers\Universal;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\MenuFoodController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\PaginateRequest;
use App\Models\Company;
use App\Models\CoreCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CoreCompanyController extends CrudAbstract
{

    public array $filter = [
        'name',
        'email',
        'phone',
        'nif',
        'zip_code',
        'address',
        'website',
        'cod_country',
        'cod_state',
        'city_id',
    ];

    // obtiene la compañía superadmin
    public function getSuperCompany(Request $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () {
            $this->row = Company::first();
            return $this->resource();
        });
    }

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }

    public function store(CompanyRequest $request)
    {
        return $this->parentStore($request);
    }

    public function update(CompanyRequest $request, CoreCompany $company)
    {
        if ($company->super_admin) {
            return response(['status' => false, 'message' => 'No se puede editar la compañia superadmin'], 422);
        }
        return $this->parentUpdate($request, $company);
    }

    public function updateSuper(CompanyRequest $request, CoreCompany $company)
    {
        return $this->parentUpdate($request, $company);
    }

    public function destroy(CoreCompany $company)
    {
        if ($company->super_admin) {
            return response(['status' => false, 'message' => 'No se puede editar la compañia superadmin'], 422);
        }
        return $this->parentDestroy(null, $company);
    }

    public function saveSetting(CoreCompany $company)
    {
        return $this->tryCatch(function () use ($company) {
            SettingController::set('company_current', 'company', $company);

            return response('', 202);
        });
    }

    public function companyCurrent()
    {
        return $this->tryCatch(function (){
            $companyId = SettingController::get("company", "company_id");
//            //$companyCurrent = SettingController::get('company_current', 'company');
//            return $this->show(Company::find($companyId));

            $this->row = CoreCompany::where(['id' => $companyId])->with('country', 'state', 'city')->first();
            if(empty($this->row)){
                return response()->json(['error' => "No company", "message" => "No se encontró la compañía seleccionada"], 404);
            }

            $controller = new CountryController();
            $this->row->select = $controller->findLocationArray($this->row->cod_country, $this->row->cod_state);
            $this->row->select = $this->row->select['data'];

            return $this->tryCatch(function () {
                return response()->json(['data' => $this->row]);
            });
        });
    }


    public function getSelectImage()
    {
        return $this->tryCatch(function (){
            $itemController = new ItemController();
            $item = $itemController->getSelectImage();

            if (!empty($item)) {
                return $item;
            }

            $menuFoodController = new MenuFoodController();
            return $menuFoodController->getSelectImage();
        });
    }

    private function setHidden($company)
    {
        if($company->country){
            $company->country->setHidden([
                'updated_at',
                'created_at',
                'latitude',
                'longitude',
                'name_native',
                'enable'
            ]);
        }

        if($company->state){
            $company->state->setHidden([
                'updated_at',
                'created_at',
                'latitude',
                'longitude',
            ]);
        }

        if($company->city){
            $company->city->setHidden([
                'updated_at',
                'created_at',
                'latitude',
                'longitude',
            ]);
        }




        return $company;
    }


    public function updateLogic()
    {
        $rule_add = [];
        if ($this->row->name != $this->request->name) {
            $rule_add['name'] = 'unique:pgsql.core.companies';
        }
        if ($this->row->nif != $this->request->nif) {
            $rule_add['nif'] = 'unique:pgsql.core.companies';
        }

        if (!empty($rule_add)) {
            // Validación directa con un mensaje de error personalizado
            $validator = Validator::make($this->request->all(), $rule_add);

            if ($validator->fails()) {
                return ['errors' => $validator->errors()];
            }
        }

        $this->row->update($this->request->validated());
        $this->setHidden($this->row);

        if ($this->request->current) {
            SettingController::set('company_current', 'company', $this->row);
        }

        return $this->row;
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($this->request);

            $companies = CoreCompany::with('country', 'state', 'city', 'subscriptions', 'payment_methods')->where(function ($query) {
                foreach ($this->request as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                }
                // verificamos que no este ni eliminado y bloqueado por el superadmin
                //$query->where('status', true);
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );

            foreach ($companies as $company) {
                $this->setHidden($company);
            }

            return $this->rows;
        });
    }

    public function storeLogic()
    {
        DB::transaction(function () {
            $this->row = CoreCompany::create($this->request->validated());
        });
        return $this->row;
    }

}
