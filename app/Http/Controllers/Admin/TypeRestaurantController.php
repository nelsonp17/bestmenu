<?php

namespace App\Http\Controllers\Admin;


use Exception;
use App\Services\TypeRestaurantService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\TypeRestaurantRequest;
use App\Http\Requests\TypeRestaurantUpdateRequest;
use App\Http\Resources\TypeRestaurantResource;
use App\Models\TypeRestaurant;

class TypeRestaurantController extends AdminController
{
    private TypeRestaurantService $TypeRestaurantService;

    public function __construct(TypeRestaurantService $typeRestaurant)
    {
        parent::__construct();
        $this->TypeRestaurantService = $typeRestaurant;
        //quitamos la proteccion por ahora
        // $this->middleware(['permission:settings'])->only('store', 'update', 'destroy', 'show');
    }

    public function index(PaginateRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return TypeRestaurantResource::collection($this->TypeRestaurantService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function store(TypeRestaurantRequest $request): \Illuminate\Http\Response|TypeRestaurantResource|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new TypeRestaurantResource($this->TypeRestaurantService->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(TypeRestaurant $typeRestaurant): \Illuminate\Http\Response|TypeRestaurantResource|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new TypeRestaurantResource($this->TypeRestaurantService->show($typeRestaurant));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(TypeRestaurantUpdateRequest $request, TypeRestaurant $typeRestaurant): \Illuminate\Http\Response|TypeRestaurantResource|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {   
        try {
            return new TypeRestaurantResource($this->TypeRestaurantService->update($request, $typeRestaurant));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(TypeRestaurant $typeRestaurant): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->TypeRestaurantService->destroy($typeRestaurant);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
