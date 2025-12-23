<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\Item;
use App\Models\ItemVariation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ItemVariationRequest;

class ItemVariationService
{
    public $itemVariation;
    public SyncController $controller;

    public function __construct()
    {
        $this->controller = new SyncController();
    }

    public function sync(Item $item): void
    {
        $this->controller->syncItem($item);
    }
    protected $itemVariationFilter = [
        'item_id',
        'item_attribute_id',
        'price',
        'status'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request, Item $item)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            $query = ItemVariation::with('item', 'itemAttribute')->where(['item_id' => $item->id])->where(
                function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->itemVariationFilter)) {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                }
            );

            // Si se quiere ordenar por el nombre del atributo, hacer join
            if ($orderColumn === 'item_attribute_name') {
                $query = $query->leftJoin('item_attributes', 'item_variations.item_attribute_id', '=', 'item_attributes.id')
                    ->select('item_variations.*')
                    ->orderBy('item_attributes.name', $orderType)
                    ->orderBy('item_variations.name', 'asc'); // Segundo criterio: ordenar por nombre de variación
            } else {
                $query = $query->orderBy($orderColumn, $orderType);
            }

            return $query->$method($methodValue);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function listGroupByAttribute(PaginateRequest $request, Item $item): \Illuminate\Support\Collection
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            $query = ItemVariation::with('item', 'itemAttribute')->where(['item_id' => $item->id])->where(
                function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->itemVariationFilter)) {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                }
            );

            // Si se quiere ordenar por el nombre del atributo, hacer join
            if ($orderColumn === 'item_attribute_name') {
                $query = $query->leftJoin('item_attributes', 'item_variations.item_attribute_id', '=', 'item_attributes.id')
                    ->select('item_variations.*')
                    ->orderBy('item_attributes.name', $orderType)
                    ->orderBy('item_variations.name', 'asc'); // Segundo criterio: ordenar por nombre de variación
            } else {
                $query = $query->orderBy($orderColumn, $orderType);
            }

            $itemVariations = $query->$method($methodValue);

            $array = [];
            if ($itemVariations) {
                foreach ($itemVariations as $itemVariation) {
                    if (!isset($array[$itemVariation->item_attribute_id])) {
                        $array[$itemVariation->item_attribute_id] = (object)[
                            'item_attribute_id' => $itemVariation->item_attribute_id,
                            'item_attribute'    => $itemVariation->itemAttribute,
                            'children'          => [
                                (object)[
                                    'id'                => $itemVariation->id,
                                    'item_id'           => $itemVariation->item_id,
                                    'item_attribute_id' => $itemVariation->item_attribute_id,
                                    'name'              => $itemVariation->name,
                                    'price'             => $itemVariation->price,
                                    'caution'           => $itemVariation->caution,
                                    'status'            => $itemVariation->status,
                                    'item'              => $itemVariation->item,
                                    'itemAttribute'     => $itemVariation->itemAttribute
                                ]
                            ]
                        ];
                    } else {
                        $array[$itemVariation->item_attribute_id]->children[] = (object)[
                            'id'                => $itemVariation->id,
                            'item_id'           => $itemVariation->item_id,
                            'item_attribute_id' => $itemVariation->item_attribute_id,
                            'name'              => $itemVariation->name,
                            'price'             => $itemVariation->price,
                            'caution'           => $itemVariation->caution,
                            'status'            => $itemVariation->status,
                            'item'              => $itemVariation->item,
                            'itemAttribute'     => $itemVariation->itemAttribute
                        ];
                    }
                }
            }
            return collect($array);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(ItemVariationRequest $request, Item $item)
    {
        try {
            $itemVariation =  ItemVariation::create($request->validated() + ['item_id' => $item->id]);
            $this->sync($item);
            return $itemVariation;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(ItemVariationRequest $request, Item $item, ItemVariation $itemVariation): ItemVariation
    {
        try {
            if ($item->id == $itemVariation->item_id) {
                tap($itemVariation)->update($request->validated());
                $this->sync($item);
                return $itemVariation;
            }
            return $itemVariation;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function destroy(Item $item, ItemVariation $itemVariation): void
    {
        try {
            if ($item->id == $itemVariation->item_id) {
                $itemVariation->delete();
                $this->sync($item);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function show(Item $item, ItemVariation $itemVariation)
    {
        try {
            return ItemVariation::where(['item_id' => $item->id, 'id' => $itemVariation->id])->first();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    private function recursiveDelete($variation)
    {
        $itemId = $variation->item_id;
        $variation->delete();

        $Variations = ItemVariation::where(['item_id' => $itemId])->get();
        foreach ($Variations as $Variation) {
            $this->recursiveDelete($Variation);
        }
    }
}
