<?php

namespace App\Http\Controllers\Universal;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Support\Facades\Cache;

class CityController extends CrudAbstract
{
    public array $filter = [
        'id',
        'name',
        'state_code',
        'latitude',
        'longitude',
        'codigo_state',
        'cod_country'
    ];

    public function index(PaginateRequest $request)
    {
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = 'cities.index.' . md5(http_build_query($queryParams));
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($request) {
            return $this->parentIndex($request);
        });
    }


    public function findCities(PaginateRequest $request, int $codState)
    {
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = "cities.find.state_{$codState}." . md5(http_build_query($queryParams));
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($request, $codState) {
            $this->request = $request;
            return $this->tryCatch(function () use ($codState) {
                $this->rows = $this->filteredListLogic($codState);
                return $this->resources();
            });
        });
    }

    public function show(City $row)
    {
        $cacheKey = "city.{$row->id}";
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($row) {
            return $this->parentShow($row);
        });
    }

    protected function resources()
    {
        return CityResource::collection($this->rows);
    }

    protected function resource()
    {
        return new CityResource($this->row);
    }

    public function updateLogic(){}

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return City::with('country','state')->where(function ($query) use ($requests) {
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
    public function filteredListLogic(int $codState)
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) use ($codState) {
            return City::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->where("codigo_state", "=", $codState)->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    public function deleteLogic(){}

    public function storeLogic(){}
}
