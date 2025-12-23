<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Models\Address;
use App\Http\Requests\AddressRequest;
use App\Http\Resources\AddressResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class AddressController extends CrudAbstract
{
    public array $filter = [
        'label',
        'address',
        'apartment',
        'latitude',
        'longitude'
    ];

    // Resources
    protected function resources()
    {
        return AddressResource::collection($this->rows);
    }

    protected function resource()
    {
        return new AddressResource($this->row);
    }
    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }
    public function store(AddressRequest $request)
    {
        return $this->parentStore($request);
    }
    public function update(AddressRequest $request, int $address)
    {
        return $this->parentUpdate($request, Address::find($address));
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function show($address)
    {
        return $this->parentShow(Address::find($address));
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function destroy(Request $request, int $address)
    {
        return $this->parentDestroy($request, Address::find($address));
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Address::where('user_id', auth()->user()->id)->where(function ($query) use ($requests) {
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
        return Address::create($this->request->validated() + ['user_id' => Auth::user()->id]);
    }
}
