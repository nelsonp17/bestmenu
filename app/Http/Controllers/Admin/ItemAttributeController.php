<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use Exception;
use App\Models\ItemAttribute;
use App\Services\ItemAttributeService;
use App\Http\Requests\ItemAttributeRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\ItemAttributeResource;

class ItemAttributeController extends AdminController
{

    public ItemAttributeService $itemAttributeService;

    public function __construct(ItemAttributeService $itemAttributeService)
    {
        parent::__construct();
        $this->itemAttributeService = $itemAttributeService;
//        $this->middleware(['permission:settings'])->only('show', 'store', 'update', 'destroy');
    }

    public function index(PaginateRequest $request, Branch $branch): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            return ItemAttributeResource::collection($this->itemAttributeService->list($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function show(ItemAttribute $itemAttribute
    ) : \Illuminate\Http\Response | ItemAttributeResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            return new ItemAttributeResource($this->itemAttributeService->show($itemAttribute));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(ItemAttributeRequest $request, Branch $branch) : \Illuminate\Http\Response | ItemAttributeResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        if ($branch->option == 1){
            return response(['status' => false, 'message' => 'Esta sucursal no tiene permiso para personalizar'], 422);
        }
        try {
            return new ItemAttributeResource($this->itemAttributeService->store($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function update(
        ItemAttributeRequest $request,
        ItemAttribute $itemAttribute
    ) : \Illuminate\Http\Response | ItemAttributeResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {

        $branch = $itemAttribute->branch;
        if ($branch->option == 1){
            return response(['status' => false, 'message' => 'Esta sucursal no tiene permiso para personalizar'], 422);
        }

        try {
            return new ItemAttributeResource($this->itemAttributeService->update($request, $itemAttribute));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(ItemAttribute $itemAttribute
    ) : \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory {
        try {
            $this->itemAttributeService->destroy($itemAttribute);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
