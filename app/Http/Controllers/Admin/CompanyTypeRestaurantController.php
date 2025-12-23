<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\CompanyTypeRestaurantRequest;
use App\Http\Requests\PaginateRequest;
use App\Models\CompanyTypeRestaurant;
use App\Models\TypeRestaurant;
use App\Rules\NumericOrArray;
use App\Services\TypeRestaurantService;
use Exception;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CompanyTypeRestaurantController extends CrudAbstract
{
    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:administrators'])->only('store', 'update', 'show');
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function index(PaginateRequest $request)
    {
        return $this->exec(function ()  {
            //$company = CoreCompany::find($company);

            $rows = $this->listLogic();
            if(!empty($this->request->name)){
                $this->rows = [
                    'list_of_found' => $rows,
                    'list_of_found_ids' => [],
                    'list_of_missing_ids' => [],
                ];
            }else{
                $this->exceptRestaurantsID = CompanyTypeRestaurant::select('type_restaurant_id')->pluck('type_restaurant_id')->toArray();
                $this->rows = [
                    'list_of_found' => $rows,
                    'list_of_found_ids' => $this->exceptRestaurantsID,
                    'list_of_missing_ids' => $this->listLogic(true),
                ];
            }

            return $this->rows;
        }, ['request' => $request, 'resource' => 'rows']);
    }

    public function show($companyTypeRestaurant)
    {
        return $this->parentShow( CompanyTypeRestaurant::find($companyTypeRestaurant) );
    }
    public function update(CompanyTypeRestaurantRequest $request, int $companyTypeRestaurant)
    {
        return $this->parentUpdate($request, CompanyTypeRestaurant::find($companyTypeRestaurant));
    }
    public function store(CompanyTypeRestaurantRequest $request)
    {
        return $this->parentStore($request);
    }
    public function destroy(CompanyTypeRestaurant $companyTypeRestaurant)
    {
        return $this->parentDestroy(null, $companyTypeRestaurant);
    }

    public function typeRestaurantList(PaginateRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        $typeRestaurant = new TypeRestaurantController(new TypeRestaurantService());
        return $typeRestaurant->index($request);
    }


    protected function resources()
    {
        return response()->json( $this->rows );
    }

    protected function resource()
    {
        return response()->json( $this->row );
    }

    public array $filter = [
        'name',
        'type_restaurant_id',
    ];


    protected array $exceptFilter = [
        'excepts'
    ];
    protected array $exceptRestaurantsID = [];
    private String $exceptionMessage;

    private function setHidden(CompanyTypeRestaurant $companyTypeRestaurant): void
    {
        $companyTypeRestaurant->typeRestaurant->setHidden([
            'updated_at',
            'created_at',
            'creator_type',
            'creator_id',
            'editor_type',
            'editor_id',
            'deleted_at'
        ]);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function listLogic($exceptRestaurantsID=false)
    {
        // no requieren paginacion, lista de filtros
        if ($exceptRestaurantsID){
            if (count($this->exceptRestaurantsID) > 0){
                $data = TypeRestaurant::select('id', 'name')->whereNotIn('id', $this->exceptRestaurantsID)
                    ->get();
            }else{
                $data = TypeRestaurant::select('id', 'name')->get();
            }
            $return = [];
            foreach ($data as $datum) {
                $return[] = [
                    'id' => (isset($datum->typeRestaurant->id)) ? $datum->typeRestaurant->id : $datum['id'],
                    'name' => (isset($datum->typeRestaurant->name)) ? $datum->typeRestaurant->name : $datum['name'],
                ];
            }
            return $return;
        }

        // requieren paginacion
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            $name = $this->request->input("name");
            if ($name){
                // Encuentra los IDs de TypeRestaurant que coinciden con el nombre.
                $typeRestaurantsIDs = TypeRestaurant::select("id")->where('name', 'ilike', "%{$name}%")->pluck('id')->toArray();

                // Luego filtra CompanyTypeRestaurant que tengan esos type_restaurant_id
                return CompanyTypeRestaurant::select('id', 'type_restaurant_id')->with('typeRestaurant')->whereIn('type_restaurant_id', $typeRestaurantsIDs)
                    ->orderBy($orderColumn, $orderType)
                    ->$method($methodValue);
            }

            return CompanyTypeRestaurant::select('id', 'type_restaurant_id')->with('typeRestaurant')->where(function ($query) use ($requests) {
                    $this->whereFilter($query, $requests);
                })
                ->orderBy($orderColumn, $orderType)
                ->$method(
                    $methodValue
                );

        });
    }

    public function storeLogic(){
        DB::transaction(function ()  {
            $this->request->validate(['type_restaurant_id' => new NumericOrArray()]);

            $typeRestaurantId = $this->request['type_restaurant_id'];
            if(!is_array($typeRestaurantId)){
                // verfica que este bien
                if(!$check = $this->check($typeRestaurantId)){
                    return $check;
                }
                // inserta
                return CompanyTypeRestaurant::create($this->request->all());
            }

            $registers = [];
            foreach ($typeRestaurantId as $item) {
                $check = $this->check($item);
                if(!$check){
                    throw new Exception($this->exceptionMessage, 422);
                }
                $registers[] = ['type_restaurant_id' => $item];
            }

            $return = [];
            foreach ($registers as $item) {
                $return = CompanyTypeRestaurant::create($item);
            }
            $this->row = $return;
        });
        return $this->row;
    }

    private function check($type_restaurant_id): bool|Exception
    {
        $check = CompanyTypeRestaurant::where(['type_restaurant_id' => $type_restaurant_id])->first();
        $checkIf = TypeRestaurant::find($type_restaurant_id);
        if(empty($checkIf)){
            $this->exceptionMessage = trans('all.message.kitchen_not_is_exist');
            return false;

        }
        if(!empty($check)){
            $this->exceptionMessage = trans('all.message.kitchen_is_exist');
            return false;
        }
        return true;
    }
}
