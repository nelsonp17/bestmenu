<?php

namespace App\Services;


use App\Http\Controllers\UtilsController;
use App\Models\Branch;
use Exception;
use App\Models\ItemAttribute;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\ItemAttributeRequest;

class ItemAttributeService
{
    public $itemAttribute;
    protected $itemAttributeFilter = [
        'name',
        'status'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request, Branch $branch)
    {
        try {
            [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            if($branch->option == 1){
                $branchMain = Branch::first();
                return ItemAttribute::where("branch_id", $branchMain->id)->where(function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->itemAttributeFilter)) {
                            $query->where($key, 'like', '%' . $request . '%');
                        }
                    }
                })->orderBy($orderColumn, $orderType)->$method(
                    $methodValue
                );
            }

            return ItemAttribute::where("branch_id", $branch->id)->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->itemAttributeFilter)) {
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
    public function store(ItemAttributeRequest $request, Branch $branch)
    {
        try {
            DB::transaction(function () use ($branch, $request) {
                if($request->validated()){
                    $data = $request->all();
                    $data['branch_id'] = $branch->id;
                    $this->itemAttribute = ItemAttribute::create($data);
                }

            });
            return $this->itemAttribute;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(ItemAttributeRequest $request, ItemAttribute $itemAttribute): ItemAttribute
    {
        try {
            DB::transaction(function () use ($request, $itemAttribute) {
                $itemAttribute->update($request->validated());
            });
            return $itemAttribute;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(ItemAttribute $itemAttribute)
    {
        try {
            DB::transaction(function () use ($itemAttribute) {
                $itemAttribute->delete();
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(ItemAttribute $itemAttribute): ItemAttribute
    {
        try {
            return $itemAttribute;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
