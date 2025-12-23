<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\ClosingDaysRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\ClosingDaysDateResource;
use App\Http\Resources\ClosingDaysResource;
use App\Models\Branch;
use App\Models\ClosingDays;
use App\Models\OpeningHour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ClosingDaysController extends CrudAbstract
{
    public array $filter = [
        'date', 'color'
    ];

    public function __construct()
    {
        parent::__construct();
//        $this->middleware(['permission:administrators'])->only('store', 'update', 'destroy');
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function index(PaginateRequest $request, Branch $branch) {

        return $this->exec(function () use ($branch) {
            return $this->listLogic($branch);
        }, ['resource' => 'rows', 'request'  => $request]);
    }


    public function store(ClosingDaysRequest $request, Branch $branch)
    {
        return $this->exec(function () use ($branch) {
            return $this->storeLogic($branch);
        }, ['resource' => 'row', 'request'  => $request]);
    }


    public function destroy(ClosingDays $daysoff)
    {
        return $this->parentDestroy(null, $daysoff);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function destroy_date($date)
    {
        return $this->exec(function () use ($date) {
            $this->tryCatch(function () use ($date) {
                DB::transaction(function () use ($date) {
                    ClosingDays::where('date', $date)->delete();
                });
            },500,true);
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function fechascierre(Branch $branch) {// : \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        return $this->tryCatch(function () use ($branch) {


            return new ClosingDaysDateResource($this->fechascierreList($branch));
        });
    }

    public function fechascierreList(Branch $branch)
    {
        $branchId = $branch->id;

        $customDayNumbers = [
            'sunday'    => 1,
            'monday'    => 2,
            'tuesday'   => 3,
            'wednesday' => 4,
            'thursday'  => 5,
            'friday'    => 6,
            'saturday'  => 7,
        ];

        $fechasAnio = [
            'dates' => [], // Arreglo para almacenar fechas
            'days'  => []  // Arreglo para almacenar días
        ];

        //fechas de cierre
        $fechasFeriados = ClosingDays::select('date', 'color')->where('branch_id', $branchId)->get();
        foreach ($fechasFeriados as $feriado) {
            $fechasAnio['dates'][] = $feriado['date'];
        }

        //días de cierre dependiendo del día que cierre el restaurante
        $fechasCierreRegular = OpeningHour::select('day_of_week')->where(['is_active' => true, 'branch_id' => $branchId])->get();

        foreach ($fechasCierreRegular as $dia) {
            $dianumero = strtolower($dia->day_of_week);
            $numeroDia = isset($customDayNumbers[$dianumero]) ? $customDayNumbers[$dianumero] : null;
            $fechasAnio['days'][] = $numeroDia;
        }

        sort($fechasAnio['dates']);
        sort($fechasAnio['days']);

        return [
            [
                'dates' => $fechasAnio['dates'],
                'days'  => $fechasAnio['days']
            ]
        ];
    }

    public function listLogic($branch=null)
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) use ($branch) {
            $branchId = $branch->id;
            return ClosingDays::where('branch_id', $branchId)->where(function ($query) use ($requests) {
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
    public function storeLogic($branch=null)
    {
        return $this->tryCatch(function () use ($branch) {
            DB::transaction(function () use ($branch) {
                $branchId = $branch->id;
                $this->row = ClosingDays::create($this->request->validated() + ['branch_id' => $branchId]);
            });

            Redis::publish('mobile_notification', json_encode(["event" => "store_closing_days", "data" => [], "scope_global" => true]));
            return $this->row;

        },500,true);
    }

    public function deleteLogic()
    {
        return $this->tryCatch(function (){
            Redis::publish('mobile_notification', json_encode(["event" => "delete_closing_days", "data" => [], "scope_global" => true]));
        }, 500, true);
    }

    public function resources()
    {
        return ClosingDaysResource::collection($this->rows);
    }

    public function resource()
    {
        return new ClosingDaysResource($this->row);
    }
}

