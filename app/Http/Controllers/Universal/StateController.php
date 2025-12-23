<?php

namespace App\Http\Controllers\Universal;


use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\StateResource;
use App\Models\State;
use Illuminate\Support\Facades\Cache;

class StateController extends CrudAbstract
{
    public array $filter = [
        'id',
        'name',
        'state_code',
        'latitude',
        'longitude',
        'cod_country'
    ];


    public function index(PaginateRequest $request)
    {
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = 'states.index.' . md5(http_build_query($queryParams));
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($request) {
            return $this->parentIndex($request);
        });
    }

    public function findStates(PaginateRequest $request, int $codCountry)
    {
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = "states.find.country_{$codCountry}." . md5(http_build_query($queryParams));
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($request, $codCountry) {
            $this->request = $request;
            return $this->tryCatch(function () use ($codCountry) {
                $this->rows = $this->filteredListLogic($codCountry);
                return $this->resources();
            });
        });
    }

    public function show(State $row)
    {
        $cacheKey = "state.{$row->id}";
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($row) {
            return $this->parentShow($row);
        });
    }

    protected function resources()
    {
        return StateResource::collection($this->rows);
    }

    protected function resource()
    {
        return new StateResource($this->row);
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return State::with('country')->where(function ($query) use ($requests) {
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
    public function filteredListLogic(int $codCountry)
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) use ($codCountry) {
            return State::with('country')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->where("cod_country", "=", $codCountry)->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    public function storeLogic(){}
}
