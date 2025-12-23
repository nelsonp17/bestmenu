<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\BusinessDayArrayRequest;
use App\Http\Requests\BusinessDayRequest;
use App\Models\BusinessDay;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\BusinessDayResource;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;


class BusinessDayController extends CrudAbstract
{
    public array $filter = [
        'code',
        'name',
        'labor',
        'status'
    ];

    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:settings'])->only('store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request){
        return $this->parentIndex($request);
    }

    public function show(BusinessDay $businessday)
    {
        return $this->parentShow($businessday);
    }

    public function store(BusinessDayRequest $request)
    {
        return $this->parentStore($request);
    }
    public function update(BusinessDayRequest $request, BusinessDay $businessday)
    {
        return $this->parentUpdate($request, $businessday);
    }

    public function destroy(BusinessDay $businessday)
    {
        return $this->parentDestroy(null, $businessday);
    }



    /**
     * @throws HttpExceptionInterface
     */
    public function update_labor_array(BusinessDayArrayRequest $request)
    {
        return $this->exec(function () use ($request) {
            DB::transaction(function () use ($request) {
                $data = $request->all();
                foreach ($data as $data_day) {
                    // Actualiza el registro correspondiente utilizando el campo 'code' como identificador único
                    BusinessDay::where('code', $data_day['code'])->update([
                        'labor'  => $data_day['labor'],
                    ]);
                }
            });

            return BusinessDay::all();
        }, ['resource' => 'rows']);
    }


    /**
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return BusinessDay::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
        return $this->tryCatch(function (){
            DB::transaction(function () {
                $this->row = BusinessDay::create($this->request->validated());
            });
            return $this->row;
        },500,true);
    }


    /**
     * Devuelve una colección de recursos de direcciones.
     *
     * Este método permite transformar una colección de modelos de Branch
     * en una colección de recursos de BusinessDayResource.
     *
     * @return mixed
     */
    public function resources()
    {
        return BusinessDayResource::collection($this->rows);
    }

    /**
     * Devuelve un recurso de dirección.
     *
     * Este método permite transformar un modelo de Branch en un recurso de
     * BusinessDayResource.
     *
     * @return mixed
     */
    public function resource()
    {
        return new BusinessDayResource($this->row);
    }
}
