<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\Item;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ItemAddonRequest;
use App\Models\ItemAddon;

class ItemAddonService
{
    public $itemExtra;
    public SyncController $controller;

    public function __construct()
    {
        $this->controller = new SyncController();
    }

    public function sync(Item $item): void
    {
        $this->controller->syncItem($item);
    }
    protected $itemExtraFilter = [
        'item_id',
        'name',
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

            return ItemAddon::with('item', 'addonItem')->where(['item_id' => $item->id])->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->itemExtraFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(ItemAddonRequest $request, Item $item)
    {
        try {
            $itemAddon = ItemAddon::create($request->validated() + ['item_id' => $item->id]);
            $this->sync($item);
            return $itemAddon;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * Actualizar un addon existente
     *
     * @param ItemAddonRequest $request
     * @param Item $item
     * @param ItemAddon $itemAddon
     * @return ItemAddon
     * @throws Exception
     */
    public function update(ItemAddonRequest $request, Item $item, ItemAddon $itemAddon)
    {
        try {
            // Verificar que el addon pertenezca al item
            if ($item->id != $itemAddon->item_id) {
                throw new Exception(trans('all.item_match'), 422);
            }

            // Actualizar el addon con los datos validados
            $itemAddon->update($request->validated());
            $this->sync($item);

            return $itemAddon;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(Item $item, ItemAddon $itemExtra)
    {
        try {
            if ($item->id == $itemExtra->item_id) {
                $itemExtra->delete();
                $this->sync($item);
            } else {
                throw new Exception(trans('all.item_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
