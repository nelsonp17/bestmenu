<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\UtilsController;
use App\Http\Resources\ZoneResource;
use App\Models\Branch;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ZoneRequest;
use App\Models\Zone;
use App\Models\ZoneStool;
use Appwrite\AppwriteException;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ZoneBarController extends CrudAbstract
{
    public $storage;
    protected $zoneFilter = [
        'name',
        'slug',
        'description',
        'status'
    ];

    protected $exceptFilter = [
        'excepts'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->storage = new StorageController();
    }

    public function index(PaginateRequest $request, Branch $branch)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            $zones = ZoneStool::where('branch_id', $branch->id)->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->zoneFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('id', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );

            return ZoneResource::collection($zones);
//            return [];
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(Zone $zone): ZoneResource|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new ZoneResource($zone);
        }
        catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(ZoneRequest $request)
    {
        // validar la imagen
        $this->request = $request;
        if ($this->request->hasFile('image')) {
            $error = $this->validateImage("image", [
                'width' => 74,
                'height' => 48
            ]);
            if(count($error) > 0){
                return response()->json([
                    'message' => 'La imagen no es válida',
                    "errors" => [
                        "image" => $error
                    ]
                ], 422);
            }
        }
        try {
            $validatedData = $request->validated();

            // 1. Busca una zona con ese nombre, incluyendo las eliminadas (withTrashed)
            $zone = ZoneStool::where(['name' => $validatedData['name'], 'branch_id' => $validatedData['branch_id']])->withTrashed()->first();

            if ($zone) {
                // 2. Si existe y está eliminada, restáurala
                if ($zone->trashed()) {
                    $zone->restore();
                }

                // 3. Ya sea restaurada o no, actualiza sus datos con los del request
                // Usamos tap para mantener el código fluido
                tap($zone)->update($validatedData);

            } else {
                // 4. Si no existe en absoluto, créala
                $zone = ZoneStool::create($validatedData);
            }

            $this->uploadParent($request, $zone);

            return new ZoneResource($zone);
//            if ($zone = ZoneStool::where('name', $request->name)->onlyTrashed()->first()){
//                $zone->restore();
//                $this->uploadParent($request, $zone);
//                return new ZoneResource($zone);
//            }
//
//            $zone = ZoneStool::create($request->validated());
//
//            $this->uploadParent($request, $zone);
//
//            return new ZoneResource($zone);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(ZoneRequest $request, ZoneStool $zone): ZoneResource|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $zone->update($request->validated());
            $this->uploadParent($request, $zone);

            return new ZoneResource($zone);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(ZoneStool $zone): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $zone->delete();
            return response('', 202);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    /**
     * @throws AppwriteException
     */
    public function uploadParent($request, $zone): bool
    {
        if($request->hasFile('image')){
            //Se guarda la imagen con el nombre de la zona de mesa
            return $this->storage->alwaysSaveAnImage(ZoneStool::class, $zone->id, $request->file("image"));
        }
        return false;
    }

    public function check_if_zone_deleted(PaginateRequest $request)
    {
        try {
            $zone = ZoneStool::where('name', $request->name)->where('branch_id', $request->branch_id)->onlyTrashed()->first();
            if ($zone) {
                return new ZoneResource($zone);
            }
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function restore(Request $request)
    {
        try {
            if (($zone = ZoneStool::where('name', $request->name)->where('branch_id', $request->branch_id)->onlyTrashed()->first())) {
                DB::transaction(function () use ($zone) {
                    $zone->restore();
                });
                return new ZoneResource($zone);
            }
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function listLogic()
    {
        // TODO: Implement listLogic() method.
    }

    public function storeLogic()
    {
        // TODO: Implement storeLogic() method.
    }
}

