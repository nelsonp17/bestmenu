<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Resources\NormalItemResource;
use Exception;
use App\Http\Requests\PaginateRequest;

class ItemController extends \App\Http\Controllers\Admin\ItemController
{

    public function index(PaginateRequest $request) {
        try {
            $this->request = $request;
            return NormalItemResource::collection($this->listLogic());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function mostPopularItems() {
        try {
            return NormalItemResource::collection(parent::mostPopularItems());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

}
