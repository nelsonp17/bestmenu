<?php

namespace App\Http\Controllers\Universal;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\CountryResource;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use function Termwind\renderUsing;

class CountryController extends CrudAbstract
{
    public array $filter = [
        'cod_country',
        'name_en',
        'name_es',
        'iso3',
        'iso2',
        'latitude',
        'longitude',
        'name_native',
        'enable'
    ];

    public function index(PaginateRequest $request)
    {
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = 'countries.index.' . md5(http_build_query($queryParams));
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($request) {
            return $this->parentIndex($request);
        });
    }

    public function countriesIso2()
    {
        $cacheKey = 'countries.iso2';
        $duration = 604800; // 1 week

        $iso2 = Cache::remember($cacheKey, $duration, function () {
            return Country::select('name_es', 'iso2')->get();
        });

        return response()->json($iso2);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function findCountries(PaginateRequest $request) {
        $this->request = $request;
        $queryParams = $request->all();
        ksort($queryParams);
        $cacheKey = 'countries.find.simpleListLogic';
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () {
            return $this->tryCatch(function () {
                $this->rows = $this->simpleListLogic();
                return $this->resources();
            });
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function findLocation(PaginateRequest $request)
    {
        $this->request = $request;
        $codCountry = $this->request->input("code_country");
        $codigoState = $this->request->input("codigo_state");
        $this->row = $this->findLocationArray($codCountry, $codigoState);

        return response()->json($this->row);
    }

    public function findLocationArray($codCountry, $codigoState)
    {
        return $this->tryCatch(function () use ($codigoState, $codCountry) {
            tenancy()->central(function () use ($codCountry, $codigoState) {
                $country = Country::select('id', 'name_es','iso2', 'name_en', 'name_native', 'iso3', 'cod_country')->get();
                $states = State::select("name", 'id', 'codigo_state', 'state_code')->where('cod_country', $codCountry)->get();
                $cities = City::select('id', "name", "codigo_state")->where("codigo_state", $codigoState)->where("cod_country", $codCountry)->get();

                $this->row = ['data' => [
                    'country' => $country,
                    'states' => $states,
                    'cities' => $cities
                ]];
            });

            return $this->row;
        });
    }

    public function show(Country $row)
    {
        $cacheKey = "country.{$row->id}";
        $duration = 604800; // 1 week

        return Cache::remember($cacheKey, $duration, function () use ($row) {
            return $this->parentShow($row);
        });
    }

    protected function resources()
    {
        return CountryResource::collection($this->rows);
    }

    protected function resource()
    {
        return new CountryResource($this->row);
    }

    public function updateLogic(){}

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Country::with('states', 'cities')->where(function ($query) use ($requests) {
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

    public function simpleListLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Country::where(function ($query) use ($requests) {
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

    public function deleteLogic(){}

    public function storeLogic(){}
}
