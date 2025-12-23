<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Controllers\Admin\ReserveController;
use App\Models\CompanyTypeRestaurant;
use App\Models\CoreCompany;
use App\Models\Item;
use App\Models\MenuFood;
use App\Models\Mobile\Reserve;
use App\Models\Mobile\Restaurant;
use App\Models\Mobile\Offer as MobileOffer;
use App\Models\Offer;
use App\Models\OpeningHour;
use App\Models\Tenant;
use App\Models\TypeRestaurant;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;

class QueryAppController extends Controller
{
//    public function getMenus(Request $request): JsonResponse
//    {
//        $validator = Validator::make($request->all(), [
//            'first' => 'required|integer|min:1',
//            'page' => 'required|integer|min:1',
//            'typeRestaurantsId' => 'nullable',
//        ]);
//
//        if ($validator->fails()) {
//            return response()->json($validator->errors(), 422);
//        }
//
//        $validated = $validator->validated();
//
//        $first = $validated['first'];
//        $page = $validated['page'];
//        $typeRestaurantsId = $validated['typeRestaurantsId'] ?? null;
//
//        // 1. Inicializar colecciones para los resultados
//        $bestOffers = new Collection();
//        $featuredMenus = new Collection();
//        $newestMenus = new Collection();
//
//        // --- OPTIMIZACIÓN: Búsqueda eficiente de Tenants ---
//        // Construimos la consulta base para los tenants.
//        $tenantsQuery = Tenant::query();
//
//        // Si se proporciona un filtro por tipo de restaurante, lo aplicamos de forma eficiente.
//        if ($typeRestaurantsId) {
//            $typeRestaurantsIdArray = explode(",", $typeRestaurantsId);
//
//            // NOTA: Esto asume que la relación entre una compañía y su tipo de restaurante
//            // está definida en la base de datos central y que los modelos Eloquent
//            // (Tenant, TenantCompany, CoreCompany, CompanyTypeRestaurant) tienen las relaciones
//            // correspondientes definidas para poder anidarlas.
//            $tenantsQuery->whereHas('tenancyCompany.company.companyTypeRestaurants', function ($query) use ($typeRestaurantsIdArray) {
//                $query->whereIn('type_restaurant_id', $typeRestaurantsIdArray);
//            });
//        }else{
//            $tenantsQuery->with('tenancyCompany.company.companyTypeRestaurants');
//        }
//
//        $tenants = $tenantsQuery->paginate(perPage: $first, page: $page);
//
//        // Si el filtro no devuelve resultados, retornamos una respuesta vacía y estructurada.
//        if ($tenants->isEmpty()) {
//            return response()->json([
//                'data' => [
//                    'best_offers' => [],
//                    'featured_menus' => [],
//                    'newest_menus' => [],
//                ],
//                'paginatorInfo' => [
//                    'total' => 0,
//                    'currentPage' => $page,
//                    'lastPage' => 1,
//                    'perPage' => $first,
//                    'count' => 0,
//                    'firstItem' => null,
//                    'lastItem' => null,
//                    'hasMorePages' => false,
//                ],
//            ]);
//        }
//
//        foreach ($tenants as $tenant) {
//            try {
//                // Ejecutar las consultas en el contexto de la base de datos de cada tenant
//                $tenant->run(function ($t) use (&$bestOffers, &$featuredMenus, &$newestMenus) {
//                    // Relaciones a cargar para tener datos completos en la respuesta
//                    $relations = ['salads', 'starters', 'mains', 'drinks', 'desserts', 'tax'];
//
//                    // --- 1. Obtener la oferta con el mayor porcentaje de descuento ---
//                    $bestOffer = MenuFood::query()
//                        ->select('menu_foods.*', 'offers.discount', 'offers.name as offer_name') // Selecciona columnas de ambas tablas
//                        ->where('menu_foods.status', Status::ACTIVE)
//                        ->where(function ($q) {
//                            $q->whereHas('salads')
//                              ->orWhereHas('starters')
//                              ->orWhereHas('mains')
//                              ->orWhereHas('drinks')
//                              ->orWhereHas('desserts');
//                        })
//                        ->join('offers', 'menu_foods.id', '=', 'offers.menu_food_id')
//                        ->where('offers.status', Status::ACTIVE)
//                        ->where('offers.end_date', '>', Carbon::now()->startOfDay())
//                        ->orderBy('offers.discount', 'desc')
//                        ->with($relations)
//                        ->first();
//
//                    if ($bestOffer) {
//                        $bestOffer->load('offer');
//                        $bestOffers->push($bestOffer->toArray() + ['tenant_id' => $t->id]);
//                    }
//
//                    // --- 2. Obtener el menú destacado ---
//                    $featuredMenu = MenuFood::query()
//                        ->where('status', Status::ACTIVE)
//                        ->where(function ($q) {
//                            $q->whereHas('salads')
//                                ->orWhereHas('starters')
//                                ->orWhereHas('mains')
//                                ->orWhereHas('drinks')
//                                ->orWhereHas('desserts');
//                        })
//                        ->where('is_featured', true)
//                        ->with($relations)
//                        ->first();
//
//                    if ($featuredMenu) {
//                        $featuredMenus->push($featuredMenu->toArray() + ['tenant_id' => $t->id]);
//                    }
//
//                    // --- 3. Obtener el menú más nuevo ---
//                    $newestMenu = MenuFood::query()
//                        ->where('status', Status::ACTIVE)
//                        ->where(function ($q) {
//                            $q->whereHas('salads')
//                                ->orWhereHas('starters')
//                                ->orWhereHas('mains')
//                                ->orWhereHas('drinks')
//                                ->orWhereHas('desserts');
//                        })
//                        ->latest() // Ordena por 'created_at' de forma descendente
//                        ->with($relations)
//                        ->first();
//
//                    if ($newestMenu) {
//                        $newestMenus->push($newestMenu->toArray() + ['tenant_id' => $t->id]);
//                    }
//                });
//            } catch (\Exception $e) {
//                Log::error("Error procesando el tenant {$tenant->id} en getMenus: " . $e->getMessage());
//                // Continuar con el siguiente tenant aunque uno falle
//                continue;
//            }
//        }
//
//        // Estructurar la respuesta final con los 3 tipos de datos
//        $response = [
//            'data' => [
//                'best_offers' => $bestOffers,
//                'featured_menus' => $featuredMenus,
//                'newest_menus' => $newestMenus,
//            ],
//            'paginatorInfo' => [
//                'total' => $tenants->total(),
//                'currentPage' => $tenants->currentPage(),
//                'lastPage' => $tenants->lastPage(),
//                'perPage' => $tenants->perPage(),
//                'count' => $tenants->count(),
//                'firstItem' => $tenants->firstItem(),
//                'lastItem' => $tenants->lastItem(),
//                'hasMorePages' => $tenants->hasMorePages(),
//            ],
//        ];
//
//        return response()->json($response);
//    }

    public function getMenus(Request $request): JsonResponse{
        $validator = Validator::make($request->all(), [
            'first' => 'required|integer|min:1',
            'page' => 'required|integer|min:1',
            'typeRestaurantsId' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validated = $validator->validated();

        $first = $validated['first'];
        $page = $validated['page'];
        $typeRestaurantsId = $validated['typeRestaurantsId'] ?? null;

        // 1. Inicializar colecciones para los resultados
        $bestOffers = new Collection();
        $featuredMenus = new Collection();
        $newestMenus = new Collection();

        // Obtén los inquilinos y aplica la paginación
        if ($typeRestaurantsId == null) {
            $tenants = Tenant::paginate(perPage: $first, page: $page);
        } else {
            $typeRestaurantsId = explode(",", $typeRestaurantsId);
            // primero buscamos el o los restaurantes
            $typeRes = TypeRestaurant::whereIn('id', $typeRestaurantsId)->pluck('id');

            // si no encuentro restaurantes devuelvo vacio
            if (count($typeRes) == 0) {
                return response()->json(
                    [
                        'data' => [],
                        'paginatorInfo' => [
                            'total' => 0,
                            'currentPage' => 1,
                            'lastPage' => 1,
                            'perPage' => $first,
                            'count' => 0,
                            'firstItem' => 0,
                            'lastItem' => 0,
                            'hasMorePages' => false,
                        ],
                    ],
                    404
                );
            }

            // mapeamos todos los tenant en busca de esos tipos de restaurantes
            $tenantsIds = [];
            $tens = Tenant::all();
            foreach ($tens as $ten) {
                $ten->run(function ($tenant) use ($typeRes, &$tenantsIds) {
                    // si encuenta aunque sea una coincidencia pasa el filtro
                    $_s = CompanyTypeRestaurant::whereIn('type_restaurant_id', $typeRes->toArray())->first();
                    if ($_s) {
                        $tenantsIds[] = $tenant->id;
                    }
                });
            }

            $tenants = Tenant::whereIn('id', $tenantsIds)->paginate(perPage: $first, page: $page);
        }

        foreach ($tenants as $tenant) {
            try {
                // Ejecutar las consultas en el contexto de la base de datos de cada tenant
                $tenant->run(function ($t) use (&$bestOffers, &$featuredMenus, &$newestMenus) {
                    $typeRestaurantsIds = CompanyTypeRestaurant::pluck('type_restaurant_id');
                    $typeRestaurantsName = tenancy()->central(function () use ($typeRestaurantsIds) {
                        return TypeRestaurant::whereIn('id', $typeRestaurantsIds)->pluck('name');
                    });
                    if(count($typeRestaurantsName) > 0){
                        $typeRestaurantsName = $typeRestaurantsName->toArray();
                        $typeRestaurantsNames = implode(", ", $typeRestaurantsName);
                        $typeRestaurantsNames = trim($typeRestaurantsNames,",");
                        $typeRestaurantsNames = trim($typeRestaurantsNames," ");
                    }else{
                        $typeRestaurantsNames = "";
                    }

                    // Relaciones a cargar para tener datos completos en la respuesta
//                    $relations = ['salads', 'starters', 'mains', 'drinks', 'desserts', 'tax'];

                    // --- 1. Obtener la oferta con el mayor porcentaje de descuento ---
                    $bestOffer = MenuFood::query()
                        ->select('menu_foods.*', 'offers.discount', 'offers.name as offer_name') // Selecciona columnas de ambas tablas
                        ->where('menu_foods.status', Status::ACTIVE)
                        ->where(function ($q) {
                            $q->whereHas('salads')
                                ->orWhereHas('starters')
                                ->orWhereHas('mains')
                                ->orWhereHas('drinks')
                                ->orWhereHas('desserts');
                        })
                        ->join('offers', 'menu_foods.id', '=', 'offers.menu_food_id')
                        ->where('offers.status', Status::ACTIVE)
                        ->where('offers.end_date', '>', Carbon::now()->startOfDay())
                        ->orderBy('offers.discount', 'desc')
//                        ->with($relations)
                        ->first();

                    if ($bestOffer) {
                        $bestOffer->load('offer');
                        $bestOffers->push($bestOffer->toArray() + ['tenant_id' => $t->id, 'type_restaurants_name_array' => $typeRestaurantsName, 'type_restaurants_names' => $typeRestaurantsNames]);
                    }

                    // --- 2. Obtener el menú destacado ---
                    $featuredMenu = MenuFood::query()
                        ->where('status', Status::ACTIVE)
                        ->where(function ($q) {
                            $q->whereHas('salads')
                                ->orWhereHas('starters')
                                ->orWhereHas('mains')
                                ->orWhereHas('drinks')
                                ->orWhereHas('desserts');
                        })
                        ->where('is_featured', true)
//                        ->with($relations)
                        ->first();

                    if ($featuredMenu) {
                        $featuredMenus->push($featuredMenu->toArray() + ['tenant_id' => $t->id, 'type_restaurants_name_array' => $typeRestaurantsName, 'type_restaurants_names' => $typeRestaurantsNames]);
                    }

                    // --- 3. Obtener el menú más nuevo ---
                    $newestMenu = MenuFood::query()
                        ->where('status', Status::ACTIVE)
                        ->where(function ($q) {
                            $q->whereHas('salads')
                                ->orWhereHas('starters')
                                ->orWhereHas('mains')
                                ->orWhereHas('drinks')
                                ->orWhereHas('desserts');
                        })
                        ->latest() // Ordena por 'created_at' de forma descendente
//                        ->with($relations)
                        ->first();

                    if ($newestMenu) {
                        $newestMenus->push($newestMenu->toArray() + ['tenant_id' => $t->id, 'type_restaurants_name_array' => $typeRestaurantsName, 'type_restaurants_names' => $typeRestaurantsNames]);
                    }
                });
            } catch (\Exception $e) {
                Log::error("Error procesando el tenant {$tenant->id} en getMenus: " . $e->getMessage());
                // Continuar con el siguiente tenant aunque uno falle
                continue;
            }
        }
        // Estructurar la respuesta final con los 3 tipos de datos
        $response = [
            'data' => [
                'best_offers' => $bestOffers,
                'featured_menus' => $featuredMenus,
                'newest_menus' => $newestMenus,
            ],
            'paginatorInfo' => [
                'total' => $tenants->total(),
                'currentPage' => $tenants->currentPage(),
                'lastPage' => $tenants->lastPage(),
                'perPage' => $tenants->perPage(),
                'count' => $tenants->count(),
                'firstItem' => $tenants->firstItem(),
                'lastItem' => $tenants->lastItem(),
                'hasMorePages' => $tenants->hasMorePages(),
            ],
        ];

        return response()->json($response);
    }

    public function getOfferMenus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first' => 'required|integer|min:1',
            'page'  => 'required|integer|min:1',
            'type_restaurant_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validated = $validator->validated();

        // Esta consulta obtiene todas las ofertas de la tabla 'app.offers'.
        // 1. Selecciona todos los campos de la oferta ('*').
        // 2. Extrae el valor del campo 'discount' del JSON 'offer' y lo convierte a un tipo numérico para poder ordenarlo correctamente.
        // 3. Filtra para excluir las ofertas donde el descuento no está definido en el JSON.
        // 4. Ordena los resultados de mayor a menor descuento.
        $offersQuery = MobileOffer::query()
            ->select('*', DB::raw("CAST(offer->>'discount' AS NUMERIC) as discount"))
            ->whereNotNull(DB::raw("offer->>'discount'"))
            ->when($validated['type_restaurant_id'] ?? null, function ($query, $typeRestaurantIds) {
                $idsArray = explode(',', $typeRestaurantIds);
                // Filtra las ofertas basándose en el tipo de restaurante a través de las relaciones.
                $query->whereHas('restaurant.typeRestaurants', function ($q) use ($idsArray) {
                    $q->whereIn('type_restaurant_id', $idsArray);
                });
            });

        $offers = $offersQuery
            ->with("restaurant.typeRestaurants")
            ->orderBy('discount', 'desc')
            ->paginate($validated['first']);

        return response()->json($offers);
    }


    public function getRestaurants(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first' => 'required|integer|min:1',
            'page' => 'required|integer|min:1',
            'typeRestaurantsId' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validated = $validator->validated();

        $first = $validated['first'];
        $page = $validated['page'];
        $typeRestaurantsId = $validated['typeRestaurantsId'] ?? ''; // Usar string vacío como default

        // 1. Crear una clave de caché única basada en todos los parámetros de la petición
        $cacheKey = "restaurants:page_{$page}:first_{$first}:types_{$typeRestaurantsId}";
        $cacheDuration = 1800; // 30 minutos

        // 2. Usar Cache::remember para obtener/guardar el resultado
        $paginatedRestaurants = Cache::remember($cacheKey, $cacheDuration, function () use ($first, $page, $typeRestaurantsId) {
            // Construimos la consulta base sobre CoreCompany, el modelo central de restaurantes
            $query = CoreCompany::query();

            // Si se especifica un filtro de tipo, lo aplicamos eficientemente con whereHas
            if (!empty($typeRestaurantsId)) {
                $typeRestaurantsIdArray = explode(',', $typeRestaurantsId);
                $query->whereHas('companyTypeRestaurants', function ($q) use ($typeRestaurantsIdArray) {
                    $q->whereIn('type_restaurant_id', $typeRestaurantsIdArray);
                });
            }

            // 3. Eager Loading para evitar N+1. Cargamos las relaciones necesarias.
            // Esto obtiene la compañía, su tenant_company y el tenant asociado en una sola consulta eficiente.
            $query->with('tenant_company.tenant');

            // 4. Ejecutar la paginación
            return $query->paginate(perPage: $first, page: $page);
        });

        // 5. Transformar los datos para la respuesta JSON.
        // Esto se hace después de obtener los datos (de la caché o la BD) para mantener la estructura deseada.
        $transformedRestaurants = $paginatedRestaurants->map(function ($restaurant) {
            return [
                'restaurant' => $restaurant->toArray(),
                'tenant' => [
                    // Aseguramos que el tenant y su id existen antes de acceder a ellos
                    'id' => $restaurant->tenant_company->tenant->id ?? null,
                ],
            ];
        });

        // 6. Construir la respuesta final con los datos transformados y la información de paginación
        return response()->json([
            'data' => $transformedRestaurants,
            'paginatorInfo' => [
                'total' => $paginatedRestaurants->total(),
                'currentPage' => $paginatedRestaurants->currentPage(),
                'lastPage' => $paginatedRestaurants->lastPage(),
                'perPage' => $paginatedRestaurants->perPage(),
                'count' => $paginatedRestaurants->count(),
                'firstItem' => $paginatedRestaurants->firstItem(),
                'lastItem' => $paginatedRestaurants->lastItem(),
                'hasMorePages' => $paginatedRestaurants->hasMorePages(),
            ],
        ]);
    }

    public function getRestaurant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tenant_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validated = $validator->validated();

        $tenantId = $validated['tenant_id'];

        // Es más limpio buscar el tenant primero y retornar 404 si no existe.
        $tenant = Tenant::find($tenantId);
        if ($tenant == null) {
            return response()->json([
                'message' => 'Restaurante no encontrado.',
                'menu' => null,
                'item' => null,
                'desserts' => null,
                'drinks' => null,
                'salads' => null,
                'starters' => null,
                'restaurant' => null,
            ], 404);
        }

        $cacheKey = "restaurant_data:{$tenantId}";
        $cacheDuration = 1800; // 30 minutos en segundos

        // Usamos Cache::remember para obtener los datos de la caché o ejecutamos la lógica si no existen.
        $response = Cache::remember($cacheKey, $cacheDuration, function () use ($tenant) {
            $data = [];
            $tenant->run(function ($tenant) use (&$data) {
                $menu = MenuFood::with('salads', 'starters', 'mains', 'drinks', 'desserts', 'offer')
                    ->where('status', Status::ACTIVE)
                    ->get();

                $_items = Item::with('letter.section')
                    ->where('status', Status::ACTIVE)
                    ->get();

                // Corregimos el bug y mejoramos la eficiencia agrupando los items por sección.
                $groupedItems = $_items->groupBy(function ($item) {
                    // Agrupamos por el nombre de la sección, manejando casos donde no exista.
                    return $item->letter->section->name ?? 'Uncategorized';
                });

                // Construimos la respuesta final.
                $data = [
                    'menu' => $menu->toArray(),
                    'item' => $_items->toArray(), // Todos los items
                    'desserts' => $groupedItems->get('Postres', collect())->toArray(),
                    'drinks' => $groupedItems->get('Bebidas', collect())->toArray(),
                    'salads' => $groupedItems->get('Ensaladas', collect())->toArray(),
                    'starters' => $groupedItems->get('Entradas', collect())->toArray(),
                    'restaurant' => $tenant->tenancyCompany->company->toArray(),
                ];
            });
            return $data;
        });

        return response()->json($response, 200);
    }

    public function getOpeningHour($tenantId, $branch): JsonResponse
    {
        $tenant = Tenant::find($tenantId);

        if (empty($tenant)) {
            return response()->json(['error' => 'Tenant not found'], 404);
        }

        $openingHourData = $tenant->run(function () use ($branch) {
            return OpeningHour::where("branch_id", $branch)->get()->toArray();
        });

        if (empty($openingHourData)) {
            return response()->json(['error' => 'Opening hour not found'], 404);
        }

        $openingHourDataParse = [];
        foreach ($openingHourData as $openingHourDatum) {
//            dd($openingHourDatum);
            $openingHourDatum['hours'] = json_decode($openingHourDatum['hours']);
//            dd($openingHourData, $openingHourDatum);
            array_push($openingHourDataParse, $openingHourDatum);
        }

        return response()->json(['data' => $openingHourDataParse]);
    }

    public function reserveAvailableZones(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'date' => 'required|string',
            'hour' => 'required|string',
            'branch_id' => 'required|uuid',
            'tenant_id' => 'required|uuid',
            'reserve_id' => 'nullable|uuid',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $tenant = Tenant::find($request->tenant_id);

        if (empty($tenant)) {
            return response()->json(['error' => 'Tenant not found'], 404);
        }
        return $tenant->run(function () use ($request) {
            $controller =new ReserveController();
            return $controller->availableZones($request);
        });

    }

    public function deleteReserve(Request $request, String $reserve): null
    {
        $reserve = Reserve::find($reserve);
        if (empty($reserve)) {
            return null;
        }
        $scope_global = $request->input("scope_global", null);
        $json = empty($scope_global) ? [] : ['scope_global' => [$scope_global]];
        $data = $reserve->toArray();
        $reserve->delete();
        ReserveController::redisPushed("delete", $data, $json);
//        Redis::publish('mobile_notification', json_encode([
//            "event" => "delete",
//            "data" => $data,
//            "scope_global" => [
//                "restaurants"
//            ]
//        ]));
        return null;

    }
}
