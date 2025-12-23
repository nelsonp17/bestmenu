<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SyncController;
use App\Libraries\AppLibrary;
use App\Models\ItemVariation;
use App\Models\LetterSectionItem;
use App\Models\MenuFood;
use App\Models\ProductBranch;
use App\Models\Branch;
use Carbon\Carbon;
use Exception;
use App\Models\Item;
use App\Http\Requests\ItemRequest;
use App\Http\Resources\ItemResource;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ChangeImageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ItemController extends CrudAbstract
{
    public SyncController $controller;
    protected $itemFilter = [
        'name',
        'slug',
        'price',
        'is_featured',
        'item_type',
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
    ];

    public function __construct()
    {
        parent::__construct();
        $this->controller = new SyncController();
        //        $this->middleware(['permission:items'])->only( 'export', 'changeImage');
        //        $this->middleware(['permission:items_create'])->only('store');
        //        $this->middleware(['permission:items_edit'])->only('update');
        //        $this->middleware(['permission:items_delete'])->only('destroy');
        //        $this->middleware(['permission:items_show'])->only('show');
    }

    public function sync(Item $item): void
    {
        $this->controller->syncItem($item);
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function index(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () use ($request) {
            $response = $this->listLogic();
            if ($request->input('simple') || $request->input('paginate', 0) == 1) {
                return ItemResource::collection($response);
            }
            return $this->resourceItems($response);
        });
    }

    public function show(Item $item)
    {
        return $this->tryCatch(function () use ($item) {
            return new ItemResource($item);
        });
    }

    public function store(ItemRequest $request)
    {
        // consultamos que no este repetido en una misma sucursal
        $find = Item::where("name", $request['name'])->whereHas("productBranches", function (Builder $query) use ($request) {
            $query->where("branch_id", $request["branch_id"]);
        })->first();
        if ($find) {
//            throw new Exception('Esta carta ya existe en esta sucursal.', 422);
            return response()->json([
                'message' => 'Esta carta ya existe en esta sucursal.',
                "errors" => [
                    "name" => ["Esta carta ya existe en esta sucursal."]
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

    public function update(ItemRequest $request, Item $item)
    {
        return $this->parentUpdate($request, $item);
    }

    public function destroy(Item $item)
    {
        return $this->parentDestroy(null, $item);
    }

    public function updateLogic()
    {
        return $this->tryCatch(function () {
            $this->request->validated();
            $data = $this->request->all() + ['slug' => Str::slug($this->request->name)];

            DB::transaction(function () use ($data) {
                $this->row->update($data);

                // si es un producto por branches
                //                ProductBranch::where('item', $this->row->id)->delete();
                //                if (!empty($this->request->branches)) {
                //                    if(count($this->request->branches)){
                //                        for ($i = 0; $i < count($this->request->branches); $i++ ){
                //                            $branch_id = $this->request->branches[$i];
                //                            $branch = ProductBranch::where(['branch_id' => $branch_id, 'item' => $this->row->id])->first();
                //                            if ($branch == null){
                //                                $n = new ProductBranch();
                //                                $n->branch_id = $branch_id;
                //                                $n->item = $this->row->id;
                //                                $n->save();
                //                            }
                //                        }
                //                    }
                //                }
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

                // actualiza la asociacion de la carta con el item
                if ($letter_section_id = $this->request->input("letter_section_id")) {
                    //dd($letter_section_id);
                    if ($this->row->letter) {
                        $this->row->letter->update(['letter_section_id' => $letter_section_id]);
                    } else {
                        // Handle the case where $item->letter is null
                        $letter = new LetterSectionItem();
                        $letter->item_id = $this->row->id;
                        $letter->letter_section_id = $letter_section_id;
                        $letter->save();
                    }
                }

                $this->upload(Item::class, "image", $this->row->id);


                //                if ($this->request->image) {
                //                    // CORRECCION A IMAGEN DUPLICADA
                //                    $item->clearMediaCollection('item');
                //                    $item->addMediaFromRequest('image')->toMediaCollection('item');
                //
                //                    //guardar url de todas la imagenes - cambiar a imagen por imagen
                //                    $array = Media::where('url_default', '=', null)->get();
                //                    foreach ($array as $media) {
                //                        $media->url_default = $media->getUrl();
                //                        $media->save();
                //                    }
                //                }
                if ($this->request->variations) {
                    $variationIdsArray = [];
                    $variationDeleteArray = [];
                    $oldVariations = $this->row->variations->pluck('id')->toArray();
                    foreach (json_decode($this->request->variations, true) as $variation) {
                        if (isset($variation['id'])) {
                            $variationIdsArray[] = $variation['id'];
                            ItemVariation::where('id', $variation['id'])->update([
                                'name' => $variation['name'],
                                'price' => $variation['price'],
                            ]);
                        } else {
                            $this->row->variations()->create($variation);
                        }
                    }

                    if ($variationIdsArray) {
                        foreach ($oldVariations as $oldVariation) {
                            if (!in_array($oldVariation, $variationIdsArray)) {
                                $variationDeleteArray[] = $oldVariation;
                            }
                        }
                    }

                    if ($variationDeleteArray) {
                        ItemVariation::whereIn('id', $variationDeleteArray)->delete();
                    }
                }
            });
            $this->sync($this->row);
            return Item::find($this->row->id);
        });
    }

    public function deleteLogic()
    {
        return $this->tryCatch(function () {
            DB::transaction(function () {
                // elimino la asociacion de la carta con el item
                //$this->row->letter->delete();

                //ProductBranch::where('item', $this->row->id)->delete();
                $this->row->variations()->delete();
                $this->row->extras()->delete();
                $this->row->addons()->delete();
                $this->row->delete();
            });
            $this->controller->deleteItem($this->row->id);
        });
    }

    //    public function destroy(Item $item)
    //    {
    //        try {
    //            $this->itemService->destroy($item);
    //            return response('', 202);
    //        } catch (Exception $exception) {
    //            return response(['status' => false, 'message' => $exception->getMessage()], 422);
    //        }
    //    }

    public function changeImage(ChangeImageRequest $request, Item $item)
    {
        $this->request = $request;
        $this->row = $item;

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

        return $this->tryCatch(function () {
            $this->upload(Item::class, "image", $this->row->id);
            return new ItemResource($this->row);
        });
    }

    public function nameList(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->tryCatch(function () use ($request) {
            return response()->json(['data' => $this->itemNameList($request)]);
        });
    }



    public function selectImage(Item $item)
    {
        $this->row = $item;
        return $this->tryCatch(function () {
            Item::whereNot('id', $this->row->id)->update(['is_main_image' => false]);
            MenuFood::whereNot('is_main_image', false)->update(['is_main_image' => false]);
            $this->row->update(['is_main_image' => true]);

            return new ItemResource($this->row);
        });
    }

    public function getSelectImage()
    {
        return $this->tryCatch(function () {
            $menuFood = Item::where('is_main_image', '=', true)->get()->first();
            if ($menuFood != null) {
                $menuFood = Item::where('is_main_image', '=', true)->get()->first();
                return new ItemResource($menuFood);
            } else {
                return [];
            }
        });
    }

    public function listLogic()
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Item::with([
                'tax', // Carga la relación 'tax' normalmente
                'letter.section' => function ($query) {
                    // Para la relación anidada 'letter.section', incluye los eliminados
                    $query->withTrashed();
                }
            ])
                // Filtrar por sucursal si se especifica
                ->when($this->request->filled('branch_id') && $this->request->input('branch_id') !== 'undefined', function (Builder $query) {
                    $branchId = $this->request->input('branch_id');
                    $query->whereHas('productBranches', function ($subQuery) use ($branchId) {
                        $subQuery->where('branch_id', $branchId);
                    });
                })
                // Si no se especifica sucursal, filtrar por sucursal actual del usuario
                ->when(!$this->request->filled('branch_id') || $this->request->input('branch_id') === 'undefined', function (Builder $query) {
                    // Obtener sucursal del usuario autenticado
                    $user = auth('sanctum')->user();
                    $currentBranchId = $user ? $this->getBranchId($user->id) : null;

                    if ($currentBranchId) {
                        $query->whereHas('productBranches', function ($subQuery) use ($currentBranchId) {
                            $subQuery->where('branch_id', $currentBranchId);
                        });
                    }
                })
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
                ->when($this->request->input('name'), function (Builder $query) {
                    $query->where('name', 'ilike', "%{$this->request->input('name')}%");
                })
                ->when($this->request->input('letter_section_id'), function (Builder $query) {
                    $query->whereHas('letter', function ($query) {
                        $query->where('letter_section_id', $this->request->input('letter_section_id'));
                    });
                })
                ->when($this->request->input('except'), function ($query) {
                    $query->whereNotIn('id', explode('|', $this->request->input('except')));
                })
                ->orderBy($orderColumn, $orderType)
                ->$method(
                    $methodValue
                );
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
//        dd($this->request);
        return $this->tryCatch(function () {
            $request = new Request(['name' => $this->request->name]);
            $this->check_if_item_deleted($request);
            if ($this->row) {
                $this->upload(Item::class, "image", $this->row->id);
                $this->row->update($this->request->validated());
                return null;
            }

            // Verificar que la imagen es obligatoria para nuevos items
            if (!$this->request->hasFile('image')) {
                throw new Exception('La imagen es obligatoria para crear un nuevo artículo.', 422);
            }



            // $this->request->order = 1;
            // $this->request->item_type = 5;
            $sectionItem = null;
            DB::transaction(function () use (&$sectionItem) {
                // verifico que existe
                $this->row = Item::create($this->request->validated() + ['slug' => Str::slug($this->request->name)]);

                // asocio la carta con el item
                $sectionItem = LetterSectionItem::create(['item_id' => $this->row->id, 'letter_section_id' => $this->request->letter_section_id]);

                $this->upload(Item::class, "image", $this->row->id);
                if ($this->request->variations) {
                    $this->row->variations()->createMany(json_decode($this->request->variations, true));
                }

                // Si se crea en la sucursal principal, copiar a las sucursales copia
                $mainBranch = Branch::first();
                if ($this->request->input("branch_id") === $mainBranch->id) {
                    $copyBranches = Branch::where('option', 1)->where('id', '!=', $mainBranch->id)->get();
                    foreach ($copyBranches as $branch) {
                        ProductBranch::create(['branch_id' => $branch->id, 'item' => $this->row->id]);
                    }
                }

                // Procesar la lógica de sucursales
                $this->processBranchLogic($this->request);
            });
            $this->sync($this->row);
            if ($sectionItem) {
                $this->controller->syncLetterSectionItem($sectionItem);
            }
            return $this->row;
        });
    }

    /**
     * Procesa la lógica de asignación de sucursales para Item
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

    /**
     * @throws HttpExceptionInterface
     */
    public function check_if_item_deleted(Request $request)
    {
        return $this->exec(function () use ($request) {
            $item = Item::where('name', $request->name)->whereHas("productBranches", function (Builder $query) use ($request) {
                $query->where("branch_id", $request["branch_id"]);
            })->onlyTrashed()->first();

            if ($item) {
                $this->row = $item;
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
            if (($item = Item::where('name', $request->name)->onlyTrashed()->first())) {
                DB::transaction(function () use ($item) {
                    // Restaurar el item principal
                    $item->restore();

                    // Restaurar las relaciones anidadas
                    $item->variations()->onlyTrashed()->restore();
                    $item->extras()->onlyTrashed()->restore();
                    $item->addons()->onlyTrashed()->restore();

                    // Asignar el item restaurado a la sucursal actual del usuario
                    $user = auth('sanctum')->user();
                    $currentBranchId = $user ? $this->getBranchId($user->id) : null;

                    if ($currentBranchId) {
                        // Verificar si ya existe la relación para evitar duplicados
                        $existingBranch = ProductBranch::where('item', $item->id)
                            ->where('branch_id', $currentBranchId)
                            ->first();

                        if (!$existingBranch) {
                            ProductBranch::create([
                                'branch_id' => $currentBranchId,
                                'item' => $item->id
                            ]);
                        }
                    }

                    $this->row = $item;
                });

                $this->sync($this->row);
                return $this->row;
            }

            return null;
        });
    }

    public function resources()
    {
        return response()->json($this->rows);
    }
    public function resource()
    {
        return new ItemResource($this->row);
    }

    public function resourceItems($_items)
    {
        $ritems = [];

        foreach ($_items as $item) {
            $price = $item->price;
            $letter_section = ($item->letter == null) ? null : $item->letter->section;
            $tax = ($item->tax == null) ? null : $item->tax;
            $variations = ($item->variations == null) ? null : $item->variations;
            $itemAttributes = (empty($variations->itemAttribute)) ? null : $variations->itemAttribute;
            $extras = ($item->extras->count() == 0) ? null : $item->extras;
            $addons = ($item->extras->count() == 0) ? null : $item->addons;
            $offer = $item->offer;

            $ritems[] = [
                "id" => $item->id,
                "name" => $item->name,
                "slug" => $item->slug,
                "tax_id" => $item->tax_id,
                "flat_price" => AppLibrary::flatAmountFormat($price),
                "convert_price" => AppLibrary::convertAmountFormat($price),
                "currency_price" => AppLibrary::currencyAmountFormat($price),
                "price" => $price,
                "item_type" => $item->item_type,
                "is_featured" => $item->is_featured,
                "status" => $item->status,
                "description" => $item->description === null ? '' : $item->description,
                "caution" => $item->caution === null ? '' : $item->caution,

                "thumb" => $item->thumb,
                "cover" => $item->cover,
                "preview" => $item->preview,
                "image" => $item->thumb, // <-- Agregado para el frontend
                "food_prep" => $item->food_prep,
                "prepared_by" => $item->prepared_by,
                "letter_section_id" => ($letter_section == null) ? null : $letter_section->id,
                "letter_section" => ($letter_section == null) ? null : [
                    'id' => $letter_section->id,
                    'name' => $letter_section->name,
                    'status' => $letter_section->status,
                    'order' => $letter_section->order,
                    'image' => $letter_section->firstImage(),
                ],
                'tax' => ($tax == null) ? [] : [
                    "id" => $tax->id,
                    "name" => $tax->name,
                    "code" => $tax->name,
                    "tax_rate" => $tax->tax_rate,
                    "tax_currency_rate" => AppLibrary::flatAmountFormat($tax->tax_rate),
                    "type" => $tax->type,
                    "status" => $tax->status,
                    "is_show_button_delete" => $tax->is_show_button_delete,
                ],
                "variations" => $variations->groupBy('item_attribute_id'),
                'itemAttributes' => ($itemAttributes == null) ? [] : [
                    'id' => $itemAttributes->id,
                    'name' => $itemAttributes->name,
                    'status' => $itemAttributes->status
                ],
                'extras' => ($extras == null) ? [] : $this->extras($extras, $item),
                'addons' => ($addons == null) ? [] : $this->addons($addons),
                'offer' => $offer,
            ];
        }


        return ['data' => $ritems];
    }

    private function addons($addons): array
    {
        $_addons = [];
        foreach ($addons as $addon) {
            $addon->variation = $this->variationTotal($addon);
            $total = $addon->variation?->price + $addon->addonItem?->price;
            $_addons[] = [
                'id' => $addon->id,
                'item_id' => $addon->item_id,
                'item_addon_id' => $addon->addon_item_id,
                'item_name' => optional($addon->item)->name,
                'addon_item_name' => optional($addon->addonItem)->name,
                'addon_item_price' => optional($addon->addonItem)->price,
                "addon_item_flat_price" => AppLibrary::flatAmountFormat(optional($addon->addonItem)->price),
                "addon_item_convert_price" => AppLibrary::convertAmountFormat(optional($addon->addonItem)->price),
                "addon_item_currency_price" => AppLibrary::currencyAmountFormat(optional($addon->addonItem)->price),
                'addon_item_status' => optional($addon->addonItem)->status,
                'variations' => json_decode($addon->addon_item_variation),
                'variation_total' => optional($addon->variation)->price,
                "variation_total_flat_price" => AppLibrary::flatAmountFormat(optional($addon->variation)->price),
                "variation_total_convert_price" => AppLibrary::convertAmountFormat(optional($addon->variation)->price),
                "variation_total_currency_price" => AppLibrary::currencyAmountFormat(optional($addon->variation)->price),
                'total' => $total,
                "total_flat_price" => AppLibrary::flatAmountFormat($total),
                "total_convert_price" => AppLibrary::convertAmountFormat($total),
                "total_currency_price" => AppLibrary::currencyAmountFormat($total),
                'variation_names' => $addon->variation?->name,
                "thumb" => $addon->addonItem?->thumb,
                "cover" => $addon->addonItem?->cover,
                "price" => $addon->addonItem?->price,
                "preview" => $addon->addonItem?->preview,
                "caution" => optional($addon->addonItem?->caution) == null ? '' : optional(
                    $addon->addonItem
                )->caution,
            ];
        }

        return $_addons;
    }

    private function variationTotal($addons)
    {
        $variationArray = $addons->addonItem?->variations?->mapWithKeys(function ($variation) {
            return [$variation->id => $variation];
        });
        if ($addons->addon_item_variation) {
            $variations = (object)json_decode($addons->addon_item_variation, true);
            $price = 0;
            $name = [];
            foreach ($variations as $variation) {
                if (isset($variationArray[$variation])) {
                    $name[] = [
                        'id' => $variationArray[$variation]->id,
                        'name' => $variationArray[$variation]->name,
                        'attribute_name' => $variationArray[$variation]->itemAttribute->name
                    ];
                    $price += $variationArray[$variation]->price;
                }
            }
            return (object)[
                'price' => $price,
                'name' => $name
            ];
        }
        return null;
    }

    private function extras($extras, $item): array
    {
        $_extras = [];
        foreach ($extras as $extra) {
            $_extras = [
                'id' => $extra->id,
                'item_id' => $extra->item_id,
                'name' => $extra->name,
                'price' => $extra->price,
                'currency_price' => AppLibrary::currencyAmountFormat($extra->price),
                'flat_price' => AppLibrary::flatAmountFormat($extra->price),
                'convert_price' => AppLibrary::convertAmountFormat($extra->price),
                'status' => $extra->status,
                "item" => $item->name,
            ];
        }
        return $_extras;
    }


    public function wmostPopularItems()
    {
        return $this->tryCatch(function () {
            //            return Item::withCount('orders')->where(['status' => Status::ACTIVE])->orderBy('orders_count', 'desc')->limit(6)->get();
            return null;
        });
    }

    // EXPORT TABLE
    public function itemExport(PaginateRequest $request)
    {
        $this->request = $request;
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) use ($request) {
            return Item::with('tax', 'letter.section')
                ->where(function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->itemFilter)) {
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
                ->when($request->input('name'), function (Builder $query) use ($request) {
                    $query->where('name', 'ilike', "%{$request->input('name')}%");
                })
                ->when($request->input('letter_section_id'), function (Builder $query) use ($request) {
                    $query->whereHas('letter', function ($query) use ($request) {
                        $query->where('letter_section_id', $request->input('letter_section_id'));
                    });
                })
                ->when($request->input('except'), function ($query) use ($request) {
                    $query->whereNotIn('id', explode('|', $request->input('except')));
                })
                ->orderBy($orderColumn, $orderType)
                ->get();
        });
    }

    // Report ARTICULO
    public function itemReport(PaginateRequest $request)
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Item::withCount('orders')
                ->where(function ($query) use ($requests) {
                    if (isset($requests['from_date']) && isset($requests['to_date'])) {
                        $first_date = date('Y-m-d', strtotime($requests['from_date']));
                        $last_date = date('Y-m-d', strtotime($requests['to_date']));
                        $query->whereDate('created_at', '>=', $first_date)->whereDate(
                            'created_at',
                            '<=',
                            $last_date
                        );
                    }
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->itemFilter)) {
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

    public function itemNameList(PaginateRequest $request)
    {
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Item::select('name')
                ->orderBy($orderColumn, $orderType)
                ->$method(
                    $methodValue
                );
        });
    }
}
