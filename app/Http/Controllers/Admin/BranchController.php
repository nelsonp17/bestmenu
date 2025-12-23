<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SettingController;
use App\Models\Item;
use App\Models\MenuFood;
use App\Models\ProductBranch;
use App\Models\SiteAdmin;
use App\Services\LetterSectionService;
use App\Services\ReservationHourServices;
use App\Services\SiteAdminService;
use Exception;
use App\Models\Branch;
use App\Http\Requests\BranchRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\BranchResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class BranchController extends CrudAbstract
{

    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:settings'])->only('store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }


    public function show(Branch $branch)
    {
        return $this->parentShow($branch);
    }

    public function store(BranchRequest $request)
    {
        return $this->parentStore($request);
    }


    public function update(BranchRequest $request, Branch $branch)
    {
        return $this->parentUpdate($request, $branch);
    }

    public function destroy(Branch $branch)
    {
        return $this->parentDestroy(null, $branch);
    }

    public array $filter = [
        'name',
        'email',
        'phone',
        'latitude',
        'longitude',
        'city',
        'state',
        'zip_code',
        'address',
        'status'
    ];

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Branch::with('country', 'state', 'city')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy('id', 'asc')->$method(
                $methodValue
            );
        });
    }

    public function storeLogic()
    {
        return $this->tryCatch(function (){
            $this->request->validated();

            $data = $this->request->all();
//            $companyCurrent = SettingController::get('company_current', "company");
//            $data['company_id'] = $companyCurrent['id'];

            $branch = Branch::create($data);
            $branchMain = Branch::first();

            // verificamos cual opción escogió el usuario
            if($branch->option == 1){
                // Tendrá las mismas cartas, menus, secciones carta y variantes cartas que la principal
                // Buscamos todas los registros de la principal
                $items = Item::with('productBranches')->when('branch_id', function (Builder $query) use ($branchMain) {
                        $branchId = $branchMain->id;
                        $query->whereHas('productBranches', function ($subQuery) use ($branchId) {
                            $subQuery->where('branch_id', $branchId);
                        });
                    })->get();

                $menus = MenuFood::with('productBranches')->when('branch_id', function (Builder $query) use ($branchMain) {
                        $branchId = $branchMain->id;
                        $query->whereHas('productBranches', function ($subQuery) use ($branchId) {
                            $subQuery->where('branch_id', $branchId);
                        });
                    })->get();


                // registramos en productBranches esos registros
                $items->each(function ($item) use ($branch) {
                    ProductBranch::create(['branch_id' => $branch->id, 'item' => $item->id]);
                });
                $menus->each(function ($menu) use ($branch) {
                    ProductBranch::create(['branch_id' => $branch->id, 'menu' => $menu->id]);
                });
            }else{
                // Sera individual
            }

            // despues de crear la sucursal, agregamos otras logicas

            // horarios...
            //$openingHour = new OpeningHourController(new OpeningHourService());
            //$openingHour->week($branch);

            $reservationHour = new ReservationHourController(new ReservationHourServices());
            $reservationHour->week($branch);

            // crear las configuraciones del sitio
            SiteAdmin::create([
                'branch_id' => $branch->id,
                'config' => [
                    "eat_at_table" => true,
                    "local_pickup" => true,
                    "reserve_table" => true,
                    "pay_reservation" => false,
                    "online_payment" => false,
                    "change_language" => true,
                    "reserve_deposit" => false,
                    "deposit_amount" => null,
                    "default_language" => 1,
                    "default_branch" => $branch->id,
                    "visibility_in_mobile_app" => false,
                    "timezone" => "Europe/Madrid",
                ],

            ]);
//            $siteAdmin = new SiteAdminController(new SiteAdminService());
//            $siteAdmin->index($branch);

            // crea las secciones carta por sucursal
//            $letterSection = new LetterSectionController( new LetterSectionService() );
//            $letterSection->seeder($branch);


            return $branch;
        },500,true);
    }

    public function deleteLogic()
    {
        return $this->tryCatch(function (){
            if (SettingController::get('site', "site_default_branch") != $this->row->id && $this->row->id != 1) {
                DB::transaction(function () {
                    // Para forzar la eliminación permanente (hard delete), usamos forceDelete().
                    // Es crucial eliminar las relaciones anidadas primero para evitar errores de clave foránea.

                    // 1. Eliminar dependencias anidadas (ej: DiningTables dentro de Zones)
                    $this->row->zones->each(function($zone) {
                        $zone->diningTables()->forceDelete();
                    });

                    // Asumiendo que ZoneStool tiene una relación 'stools'
                    $this->row->zonesStools->each(function($zoneStool) {
                        if (method_exists($zoneStool, 'stools')) {
                            $zoneStool->stools()->forceDelete();
                        }
                    });

                    // 2. Forzar eliminación de relaciones directas
                    $this->row->letterSections()->forceDelete();
                    $this->row->siteAdmins()->forceDelete();
                    $this->row->zones()->forceDelete();
                    $this->row->zonesStools()->forceDelete();
                    $this->row->openingHours()->forceDelete();
                    $this->row->closingDays()->forceDelete();
                    $this->row->itemsAttributes()->forceDelete();
                    $this->row->products()->forceDelete();

                    // 3. Finalmente, eliminar la sucursal. Esto dispara el Observer.
                    $this->row->delete();
                });
            } else {
                throw new Exception("Default branch not deletable", 422);
            }
        }, 500, true);
    }

    public function resources()
    {
        return BranchResource::collection($this->rows);
    }

    public function resource()
    {
        return new BranchResource($this->row);
    }
}
