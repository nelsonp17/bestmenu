<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Ask;
use App\Enums\Status;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SyncController;
use App\Libraries\AppLibrary;
use App\Models\Item;
use App\Models\MenuFood;
use App\Models\Branch;
use App\Http\Requests\MenuFoodRequest;
use App\Http\Resources\MenuFoodResource;
use App\Models\MenuFoodDrink;
use App\Models\MenuFoodDrinkInclude;
use App\Models\MenuFoodStarterInclude;
use App\Models\MenuFoodStarter;
use App\Models\MenuFoodDessert;
use App\Models\MenuFoodMain;
use App\Models\MenuFoodSalad;
use App\Models\ProductBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ChangeImageRequest;

use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class MenuFoodController extends CrudAbstract
{

    public SyncController $controller;
    public function __construct()
    {
        parent::__construct();
        $this->controller = new SyncController();
        //        $this->middleware(['permission:menu-foods'])->only( 'export', 'changeImage');
        //        $this->middleware(['permission:menu-foods_create'])->only('store');
        //        $this->middleware(['permission:menu-foods_edit'])->only('update');
        //        $this->middleware(['permission:menu-foods_delete'])->only('destroy');
        //        $this->middleware(['permission:menu-foods_show'])->only('show');
    }

    public function sync(MenuFood $menuFood): void
    {
        $menuFood->loadMissing([
            'mains',
            'salads',
            'starters', // Cargar la relación anidada para starters
            'drinks',   // Cargar la relación anidada para drinks
            'desserts',
            'tax',
            'offer',
            'includeStarter',
            'includeDrink'
        ]);
        $this->controller->syncMenu($menuFood);
    }

    public function index(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->listLogic();
    }

    public function show(MenuFood $menuFood)
    {
        $menuFood->loadMissing(['includeStarter', 'includeDrink']);
        return $this->tryCatch(function () use ($menuFood) {
            return response()->json(['data' => $menuFood]);
        });
    }

    public function store(MenuFoodRequest $request)
    {
        // consultamos que no este repetido en una misma sucursal
        $find = MenuFood::where("name", $request['name'])->whereHas("productBranches", function (Builder $query) use ($request) {
            $query->where("branch_id", $request["branch_id"]);
        })->first();
        if ($find) {
            return response()->json([
                'message' => 'Este menu ya existe en esta sucursal.',
                "errors" => [
                    "name" => ["Este menu ya existe en esta sucursal."]
                ]
            ], 422);
        }

        // validar la imagen
        $this->request = $request;
        if ($this->request->hasFile('image')) {
            $error = $this->validateImage("image", [
                'width' => 512,
                'height' => 512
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

        return $this->parentStore($request);
    }

    public function update(MenuFoodRequest $request, MenuFood $menuFood)
    {
        return $this->parentUpdate($request, $menuFood);
    }

    public function destroy(MenuFood $menuFood)
    {
        return $this->parentDestroy(null, $menuFood);
    }


    public function selectImage(MenuFood $menuFood)
    {
        $this->row = $menuFood;
        return $this->exec(function () use ($menuFood) {
            MenuFood::whereNot('id', $menuFood->id)->update(['is_main_image' => false]);
            Item::whereNot('is_main_image', false)->update(['is_main_image' => false]);
            $menuFood->update(['is_main_image' => true]);

            return $menuFood;
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function getSelectImage()
    {
        return $this->exec(function () {
            $menuFood = MenuFood::where('is_main_image', '=', true)->get()->first();
            if ($menuFood != null) {
                //                return new MenuFoodResource($this->menuFoodService->getSelectImage());
                return $menuFood;
            }
            return [];
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function changeImage(ChangeImageRequest $request, MenuFood $menuFood)
    {
        $this->row = $menuFood;
        $this->request = $request;

        // validar la imagen
        if ($this->request->hasFile('image')) {
            $error = $this->validateImage("image", [
                'width' => 512,
                'height' => 512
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
        return $this->exec(function () {
            $this->upload(MenuFood::class, "image", $this->row->id);

            $this->sync($this->row);

            return $this->row;
        });
    }


    /**
     * @throws HttpExceptionInterface
     */
    public function nameList(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->exec(function () {
            return $this->nameListPaginate();
        });
    }

    public function nameListPaginate()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return MenuFood::select('name')
                ->orderBy($orderColumn, $orderType)
                ->$method(
                    $methodValue
                );
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function list()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            $request = $this->request;

            return MenuFood::with('tax')
                ->where(function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->filter)) {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                })
                ->when($request->input('name'), function (Builder $query) use ($request) {
                    $query->where('name', 'ilike', "%{$request->input('name')}%");
                })
                ->when($request->input('except'), function ($query) use ($request) {
                    $query->whereNotIn('id', explode('|', $request->input('except')));
                })
                // Filtrar por sucursal si se especifica
                ->when($request->input('branch_id'), function (Builder $query) use ($request) {
                    $branchId = $request->input('branch_id');
                    $query->whereHas('productBranches', function ($subQuery) use ($branchId) {
                        $subQuery->where('branch_id', $branchId);
                    });
                })
                // Si no se especifica sucursal, filtrar por sucursal actual del usuario
                ->when(!$request->input('branch_id'), function (Builder $query) {
                    // Obtener sucursal del usuario autenticado
                    $user = auth('sanctum')->user();
                    $currentBranchId = $user ? $this->getBranchId($user->id) : null;

                    if ($currentBranchId) {
                        $query->whereHas('productBranches', function ($subQuery) use ($currentBranchId) {
                            $subQuery->where('branch_id', $currentBranchId);
                        });
                    }
                })
                ->orderBy($orderColumn, $orderType)
                ->$method(
                    $methodValue
                );
        });
    }

    public function offer()
    {
        return $this->tryCatch(function () {
            $request = $this->request;

            $menus = MenuFood::select('id', 'name', 'price')
                // Filtrar por sucursal si se especifica
                ->when($request->input('branch_id'), function ($query, $branchId) {
                    $query->whereHas('productBranches', function ($subQuery) use ($branchId) {
                        $subQuery->where('branch_id', $branchId);
                    });
                })
                // Si no se especifica sucursal, filtrar por la sucursal actual del usuario
                ->when(!$request->input('branch_id'), function ($query) {
                    $user = auth('sanctum')->user();
                    $currentBranchId = $user ? $this->getBranchId($user->id) : null;

                    if ($currentBranchId) {
                        $query->whereHas('productBranches', function ($subQuery) use ($currentBranchId) {
                            $subQuery->where('branch_id', $currentBranchId);
                        });
                    }
                })
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($menu) { // Usamos map para una transformación más limpia
                    return [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'flat_price' => $menu->price,
                        'image' => $menu->thumb,
                    ];
                });

            return ['data' => $menus];
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function listLogic()
    {
        return $this->tryCatch(function () {
            $opc = $this->request->input('opc');
            return match ($opc) {
                'offer-select' =>  response()->json($this->offer()),
                default => MenuFoodResource::collection($this->list())
            };
        });
    }

    public function updateLogic()
    {
        return $this->tryCatch(function () {
            DB::transaction(function () {
                if ($this->request->is_featured) {
                    // 1. Obtenemos solo los IDs de los menús a actualizar. Es más eficiente que cargar los modelos completos.
                    $menuIdsToUpdate = MenuFood::where('is_featured', true)
                        ->where('id', '!=', $this->row->id)
                        ->pluck('id');

                    // Solo actuamos si encontramos menús para actualizar.
                    if ($menuIdsToUpdate->isNotEmpty()) {
                        // 2. Realizamos la actualización masiva en una sola consulta.
                        MenuFood::whereIn('id', $menuIdsToUpdate)->update(['is_featured' => false]);

                        // 3. Volvemos a cargar los modelos desde la BD para tener su estado actualizado.
                        $updatedMenus = MenuFood::whereIn('id', $menuIdsToUpdate)->get();

                        // 4. Ahora sí, sincronizamos cada menú con sus datos más recientes.
                        foreach ($updatedMenus as $menu) {
                            $this->sync($menu);
                        }
                    }
                }

                // 1. Actualiza los campos principales del modelo MenuFood
                $this->row->update($this->request->validated());

                // 2. Sincroniza las sucursales si el parámetro 'branches' viene en la petición
                if ($this->request->has('branches')) {
                    // Aseguramos que los IDs de las sucursales sean un array
                    $newBranchIds = is_array($this->request->branches)
                        ? $this->request->branches
                        : json_decode($this->request->branches, true);

                    // Obtenemos los IDs de las sucursales actualmente asociadas
                    $currentBranchIds = $this->row->productBranches()->pluck('branch_id')->toArray();

                    // --- Eliminamos las asociaciones obsoletas ---
                    $branchesToDelete = array_diff($currentBranchIds, $newBranchIds);
                    if (!empty($branchesToDelete)) {
                        $this->row->productBranches()->whereIn('branch_id', $branchesToDelete)->delete();
                    }

                    // --- Añadimos las nuevas asociaciones ---
                    $branchesToAdd = array_diff($newBranchIds, $currentBranchIds);
                    if (!empty($branchesToAdd)) {
                        // Preparamos los datos para una inserción masiva y eficiente
                        $dataToInsert = collect($branchesToAdd)->map(function ($branchId) {
                            return ['branch_id' => $branchId];
                        })->all();

                        $this->row->productBranches()->createMany($dataToInsert);
                    }
                }
            });
            $this->sync($this->row);
            return $this->row;
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
        return $this->tryCatch(function () {
            $request = new Request(['name' => $this->request->name]);
            $this->check_if_item_deleted($request);
            if ($this->row) {
                $this->upload(MenuFood::class, "image", $this->row->id);
                $this->row->update($this->request->validated());
                return null;
            }
            DB::transaction(function () {
                $request = $this->request;
                $this->row = MenuFood::create($request->validated() + ['slug' => Str::slug($request->name)]);
                $this->upload(MenuFood::class, "image", $this->row->id);

                if ($request->variations) {
                    $this->row->variations()->createMany(json_decode($request->variations, true));
                }

                if ($this->request->is_featured) {
                    MenuFood::whereNot('id', $this->row->id)->update(['is_featured' => false]);
                }

                // Si se crea en la sucursal principal, copiar a las sucursales copia
                $mainBranch = Branch::first();
                if ($request->input("branch_id") === $mainBranch->id) {
                    $copyBranches = Branch::where('option', 1)->where('id', '!=', $mainBranch->id)->get();
                    foreach ($copyBranches as $branch) {
                        ProductBranch::create(['branch_id' => $branch->id, 'menu' => $this->row->id]);
                    }
                }

                // Procesar la lógica de sucursales
                $this->processBranchLogic($request);
            });
            $this->sync($this->row);
        }, 500, true);
    }

    /**
     * Procesa la lógica de asignación de sucursales para MenuFood
     */
    private function processBranchLogic($request)
    {
        $branchId = $request->input('branch_id');

        // Si branch_id es 0 = Todas las sucursales existentes
        if ($branchId === '0' || $branchId === 0) {
            // Obtener todas las sucursales activas y crear un registro para cada una
            $allBranches = Branch::where('status', \App\Enums\Status::ACTIVE)->pluck('id')->toArray();

            if (!empty($allBranches)) {
                $dataToInsert = collect($allBranches)->map(function ($branchId) {
                    return ['branch_id' => $branchId];
                })->all();

                $this->row->productBranches()->createMany($dataToInsert);
            }
        }
        // Si viene branch_id específico, asignar solo a esa sucursal
        else if (!empty($branchId)) {
            $this->row->productBranches()->create([
                'branch_id' => $branchId
            ]);
        }
    }

    public function deleteLogic()
    {
        return $this->tryCatch(function () {
            $menuFood = $this->row;
            DB::transaction(function () use ($menuFood) {
                // Eliminar las relaciones sin filtros de status
                MenuFoodStarter::where('menu_food_id', $menuFood->id)->delete();
                MenuFoodDessert::where('menu_food_id', $menuFood->id)->delete();
                MenuFoodDrink::where('menu_food_id', $menuFood->id)->delete();
                MenuFoodMain::where('menu_food_id', $menuFood->id)->delete();
                MenuFoodSalad::where('menu_food_id', $menuFood->id)->delete();

                // Eliminar las relaciones de inclusión
                MenuFoodStarterInclude::where('menu_food_id', $menuFood->id)->delete();
                MenuFoodDrinkInclude::where('menu_food_id', $menuFood->id)->delete();

                // No eliminamos los registros de product_branches para permitir restauración
                // ProductBranch::where('menu', $menuFood->id)->delete();

                // Eliminar el menú principal
                $menuFood->delete();
            });
            // Comentamos la llamada a deleteMenu ya que causa error con UUIDs
            // $this->controller->deleteMenu($this->row->id);
        }, 500, true);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function check_if_item_deleted(Request $request)
    {

        return $this->exec(function () use ($request) {
            $menuFood = MenuFood::where("name", $request['name'])->whereHas("productBranches", function (Builder $query) use ($request) {
                $query->where("branch_id", $request["branch_id"]);
            })->onlyTrashed()->first();

            if ($menuFood) {
                $this->row = $menuFood;
                return $this->row;
            }
            return null;
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function restore(Request $request)
    {
        return $this->exec(function () use ($request) {
            // Buscar por nombre solo, igual que en ItemController
            $menuFood = MenuFood::where("name", $request['name'])->onlyTrashed()->first();

            if ($menuFood) {
                DB::transaction(function () use ($menuFood) {
                    // Restaurar el menú principal
                    $menuFood->restore();

                    // Restaurar las relaciones anidadas
                    $menuFood->starters()->restore();
                    $menuFood->desserts()->restore();
                    $menuFood->drinks()->restore();
                    $menuFood->mains()->restore();

                    // Asignar el menú restaurado a la sucursal actual del usuario
                    $user = auth('sanctum')->user();
                    $currentBranchId = $user ? $this->getBranchId($user->id) : null;

                    if ($currentBranchId) {
                        // Verificar si ya existe la relación para evitar duplicados
                        $existingBranch = ProductBranch::where('menu', $menuFood->id)
                            ->where('branch_id', $currentBranchId)
                            ->first();

                        if (!$existingBranch) {
                            ProductBranch::create([
                                'branch_id' => $currentBranchId,
                                'menu' => $menuFood->id
                            ]);
                        }
                    }

                    $this->row = $menuFood;
                });
            }


            /**if ($menuFood ) {
                $menuFood->restore();
                $menuFood->starters()->restore();
                $menuFood->desserts()->restore();
                $menuFood->drinks()->restore();
                $menuFood->mains()->restore();
                $this->row = $menuFood;

                $this->sync($this->row);
                return $this->row;
            }**/

            return null;
        });
    }

    public function resources()
    {
        return MenuFoodResource::collection($this->rows);
    }

    public function resource()
    {
        return new MenuFoodResource($this->row);
    }

    protected array $menuFoodFilter = [
        'name',
        'slug',
        'price',
        'is_featured',
        'tax_id',
        'status',
        'order',
        'description',
        'food_prep',
        'prepared_by',
        'except'
    ];
    public array $filter = [
        'slug',
        'price',
        'is_featured',
        'tax_id',
        'status',
        'order',
        'description',
        'food_prep',
        'prepared_by',
        //        'except'
    ];

    public function menuFoodReport(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return MenuFood::withCount('orders')
                ->where(function ($query) use ($requests) {
                    if (isset($requests['from_date'])  && isset($requests['to_date'])) {
                        $first_date = date('Y-m-d', strtotime($requests['from_date']));
                        $last_date  = date('Y-m-d', strtotime($requests['to_date']));
                        $query->whereDate('created_at', '>=', $first_date)->whereDate(
                            'created_at',
                            '<=',
                            $last_date
                        );
                    }
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->menuFoodFilter)) {
                            if ($key == "except") {
                                $explodes = explode('|', $request);
                                if (count($explodes)) {
                                    foreach ($explodes as $explode) {
                                        $query->where('id', '!=', $explode);
                                    }
                                }
                            } else {
                                $query->where($key, 'like', '%' . $request . '%');
                            }
                        }
                    }
                })
                //                ->orderBy($orderColumn, $orderType)
                ->orderBy('orders_count', 'desc') // Ordenar por el conteo de órdenes
                ->$method(
                    $methodValue
                );
        });
    }
    public function menuExport(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) use ($request) {
            return MenuFood::with('tax')
                ->where(function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->filter)) {
                            //                            if ($key == "except") {
                            //                                $explodes = explode('|', $request);
                            //                                if (count($explodes)) {
                            //                                    foreach ($explodes as $explode) {
                            //                                        $query->where('id', '!=', $explode);
                            //                                    }
                            //                                }
                            //                            } else {
                            //                                $query->where($key, 'like', '%' . $request . '%');
                            //                            }
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                })
                ->when($request->input('name'), function (Builder $query) use ($request) {
                    $query->where('name', 'ilike', "%{$request->input('name')}%");
                })
                ->when($request->input('except'), function ($query) use ($request) {
                    $query->whereNotIn('id', explode('|', $request->input('except')));
                })
                ->orderBy($orderColumn, $orderType)
                ->get();
        });
    }

    public function featuredMenuFoods()
    {
        return $this->tryCatch(function () {
            return MenuFood::where(['is_featured' => Ask::YES, 'status' => Status::ACTIVE])->inRandomOrder()->limit(8)->get();
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function mostPopularMenuFoods()
    {
        return $this->tryCatch(function () {
            return MenuFood::withCount('orders')->where(['status' => Status::ACTIVE])->orderBy('orders_count', 'desc')->limit(6)->get();
        });
    }

    public function includeDrink($menu, Request $request)
    {
        return $this->tryCatch(function () use ($request, $menu) {
            $include = MenuFoodDrinkInclude::updateOrCreate([
                'menu_food_id' => $menu,
            ], ["include" => $request->input('include') ?? 0]);

            $this->controller->syncDrinkStarter($include);

            return $include;
        });
    }

    public function includeStarter($menu, Request $request)
    {
        return $this->tryCatch(function () use ($request, $menu) {
            $include = MenuFoodStarterInclude::updateOrCreate([
                'menu_food_id' => $menu,
            ], ["include" => $request->input('include', 0)]);

            $this->controller->syncIncludeStarter($include);

            return $include;
        });
    }
}
