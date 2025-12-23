<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Models\Mobile\Order;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TableOrderController extends CrudAbstract
{
    /**
     * @throws HttpExceptionInterface
     */
    public function index(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->tryCatch(function (){
            return response()->json($this->listLogic());
        });
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Order::with(['customer', 'diningTable'])
                ->when($this->request->from_date, function ($query) {
                    $query->whereDate('created_at', '>=', $this->request->from_date);
                })
                ->when($this->request->status, function ($query) {
                    $query->where('status', '=', $this->request->status);
                })
                ->when($this->request->serial, function ($query) {
                    $query->where('serial', '=', $this->request->serial);
                })
                ->when($this->request->to_date, function ($query) {
                    $query->whereDate('created_at', '<=', $this->request->to_date);
                })
                ->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    public function show(Order $order)
    {
        return $this->tryCatch(function () use ($order) {
            return response()->json(['data' => $order->load(['customer', 'diningTable', 'waiter'])]);
        });
    }

    public function changeStatus(Order $order, PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($order, $request) {
            $order->status = $request->status;
            $order->save();
            return response()->json($order);
        });
    }

    public function changePaymentStatus(Order $order, PaginateRequest $request)
    {
        return $this->tryCatch(function () use ($order, $request) {
            $order->payment_status = $request->payment_status;
            $order->save();
            return response()->json($order);
        });
    }

    public function storeLogic()
    {
        // TODO: Implement storeLogic() method.
    }
}
