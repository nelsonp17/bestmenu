<?php

namespace App\Http\Controllers\Table;


use App\Exports\DiningTableExport;
use App\Exports\StoolExport;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\ChangeImageRequest;
use App\Http\Requests\DiningTableRequest;
use App\Http\Requests\StoolRequest;
use App\Models\DiningTable;
use App\Models\Stool;
use App\Models\Zone;
use App\Models\ZoneStool;
use Appwrite\AppwriteException;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\DiningTableResource;
use App\Http\Resources\StoolResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StoolsController extends CrudAbstract
{

    public array $filter = [
        'table_number',
        'branch_id',
        'status',
        'zone_id',
        'maximum_capacity',
        'minimum_capacity',
        'join',
        'description'
    ];

    // Resources
    protected function resources()
    {
        return StoolResource::collection($this->rows);
    }

    protected function resource()
    {
        return new StoolResource($this->row);
    }

    // CRUD
    public function index(PaginateRequest $request){
        return $this->parentIndex($request);
    }

    public function show(Stool $row){
        return $this->parentShow($row);
    }

    public function destroy(Stool $row)
    {
        return $this->parentDestroy(null, $row);
    }

    public function update(StoolRequest $request, Stool $row)
    {
        return $this->parentUpdate($request, $row);
    }

    public function changeImage(ChangeImageRequest $request, Stool $row)
    {
        $this->request = $request;
        $this->row = $row;

        return $this->tryCatch(function () {
            $this->upload(Stool::class, 'image', $this->row->id);
            return $this->resource();
        });
    }

    public function store(StoolRequest $request)
    {
        if($request->input("branch_id", null) == null){
            return response()->json([
                'message' => "La sucursal es requerida",
                "errors" => [
                    "table_number" => "La sucursal es requerida"
                ]
            ], 422);

        }
        // if existe el numero de mesa en esta sucursal
        $tmp = Stool::where(['table_number' => $request->table_number])
            ->whereHas("zone.branch", function (Builder $query) use ($request) {
                $query->where('id', $request->branch_id);
            })
            ->first();

        if ($tmp){
            return response()->json([
                'message' => "La mesa ya existe en esta sucursal",
                "errors" => [
                    "table_number" => "La mesa ya existe en esta sucursal"
                ]
            ], 422);
        }
//        dd($tmp);
        return $this->parentStore($request);
    }

    public function exportExcel(PaginateRequest $request, string $filename)
    {
        $this->request = $request;
        return $this->tryCatch(function () use ($filename) {
            return Excel::download(new StoolExport($this, $this->request), $filename);
        });

    }

    // Logic
    public function generateQr(string $table_number)
    {
        $tenantID = tenancy()->tenant->id;
        return tenancy()->central(function () use ($tenantID, $table_number) {
            $ext = "svg";
            $filename = Str::random(10) . $ext;
    //        $slug = Str::slug($table_number);
    //        $url = URL::to('/') . "/#/menu/" . $slug;

            $data = [
                "tenant_id" => $tenantID,
                "table_number" => $table_number,
                "is_qr_code" => true,
            ];
            $dataString = json_encode($data);

            if (!File::exists(storage_path('app/public/qr_codes/'))) {
                File::makeDirectory(storage_path('app/public/qr_codes/'),0777, true, true);
            }
            $path = "app/public/qr_codes/$filename.$ext";
            QrCode::format($ext)->size(200)->generate($dataString, storage_path($path));

            return [$dataString, $path];
        });
    }

    // Logic CRUD

    /**
     * @throws AppwriteException
     */
    public function updateLogic()
    {
        return tap($this->row)->update($this->request->validated());
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Stool::with('zone.branch')->with('zone')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        if ($key == "except") {
                            $explodes = explode('|', $request);
                            if (count($explodes)) {
                                foreach ($explodes as $explode) {
                                    $query->where('id', '!=', $explode);
                                }
                            }
                        } else {
                            if ($key == "branch_id") {
                                $query->whereHas('zone', function ($q) use ($request) {
                                    $q->where('branch_id', $request);
                                });
                            } else {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }

    public function deleteLogic(): void
    {
        if (File::exists($this->row->qr_code)) {
            File::delete($this->row->qr_code);
        }

//        dd($this->row->toArray());

        $this->row->delete();
        log::info('diningTable->users', ['diningTable->users' => $this->row->id]);
    }

    public function storeLogic()
    {
        DB::transaction(function () {
            $this->row = Stool::create($this->request->validated());
        });

        return $this->row;
    }
}
