<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentMethodController extends CrudAbstract
{
    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }
    public function store(PaymentMethodRequest $request)
    {
        return $this->parentStore($request);
    }
    public function update(PaymentMethodRequest $request, PaymentMethod $paymentMethod)
    {
        return $this->parentUpdate($request, $paymentMethod);
    }
    public function destroy(Request $request, PaymentMethod $paymentMethod)
    {
        return $this->parentDestroy($request, $paymentMethod);
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return PaymentMethod::where(function ($query) use ($requests) {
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

    public function storeLogic()
    {
        DB::transaction(function (){
            $this->row = PaymentMethod::create($this->request->validated());
        });
        return $this->row;
    }
}
