<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Models\MethodPayment;
use App\Http\Requests\MethodPaymentRequest;
use App\Http\Resources\MethodPaymentResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class MethodPaymentController extends CrudAbstract
{
    /**
     * @var array
     */
    public array $filter = ['name', 'status'];

    /**
     * @param PaginateRequest $request
     * @return JsonResponse
     */
    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }

    /**
     * @param MethodPaymentRequest $request
     * @return JsonResponse
     */
    public function store(MethodPaymentRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            $paymentMethods = $request->validated()['name'];
            $all = MethodPayment::all();
            foreach ($all as $item) {
                $item->update(['status' => false]);
            }

            foreach ($paymentMethods as $paymentMethod) {
                MethodPayment::updateOrCreate(
                    ['name' => $paymentMethod],
                    ['status' => true]
                );
            }
            return response()->json(['message' => 'Payment methods updated successfully.']);
        }, 500, true);
    }

    /**
     * @param MethodPaymentRequest $request
     * @param MethodPayment $method_payment
     * @return JsonResponse
     */
    public function update(MethodPaymentRequest $request, MethodPayment $method_payment)
    {
        return $this->parentUpdate($request, $method_payment);
    }

    /**
     * @param MethodPayment $method_payment
     * @return JsonResponse
     */
    public function destroy(string $method_payment)
    {

//        return $this->parentDestroy(null, $method_payment);
        return $this->tryCatch(function () use ($method_payment) {
            $method_payment = MethodPayment::findOrFail($method_payment);
            $method_payment->delete();
        }, 500, true);
    }

    /**
     * @param MethodPayment $method_payment
     * @return JsonResponse
     */
    public function show(MethodPayment $method_payment)
    {
        return $this->parentShow($method_payment);
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Database\Eloquent\Collection
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return MethodPayment::where(function ($query) use ($requests) {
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
     * @return MethodPayment
     * @throws HttpExceptionInterface
     */
    public function updateLogic()
    {
        return $this->tryCatch(function (){
            MethodPayment::query()->update(['status' => false]);

            $request = $this->request->validated();
            $this->row->update($request);
            return $this->row;
        }, 500, true);
    }

    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function resources()
    {
        return MethodPaymentResource::collection($this->rows);
    }

    /**
     * @return MethodPaymentResource
     */
    public function resource()
    {
        return new MethodPaymentResource($this->row);
    }

    public function storeLogic()
    {
        // TODO: Implement storeLogic() method.
    }
}
