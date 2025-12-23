<?php

namespace App\Services;


use App\Http\Controllers\SyncController;
use App\Http\Controllers\UtilsController;
use Exception;
use App\Models\Item;
use App\Models\ItemExtra;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ItemExtraRequest;

class ItemExtraService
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

            return ItemExtra::with('item')->where(['item_id' => $item->id])->where(function ($query) use ($requests) {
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
    public function store(ItemExtraRequest $request, Item $item)
    {
        try {
            $itemExtra =  ItemExtra::create($request->validated() + ['item_id' => $item->id]);
            $this->sync($item);
            return $itemExtra;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(ItemExtraRequest $request, Item $item, ItemExtra $itemExtra)
    {
        try {
            if ($item->id == $itemExtra->item_id) {
                tap($itemExtra)->update($request->validated());
                $this->sync($item);
                return $itemExtra;

            } else {
                throw new Exception(trans('all.item_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(Item $item, ItemExtra $itemExtra)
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

    /**
     * @throws Exception
     */
    public function show(Item $item, ItemExtra $itemExtra)
    {
        try {
            if ($item->id == $itemExtra->item_id) {
                return $itemExtra;
            } else {
                throw new Exception(trans('all.item_match'), 422);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
