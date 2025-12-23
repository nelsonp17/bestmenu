<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Resources\NormalMenuFoodResource;
use App\Http\Requests\PaginateRequest;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class MenuFoodController extends \App\Http\Controllers\Admin\MenuFoodController
{

    /**
     * @throws HttpExceptionInterface
     */
    public function index(PaginateRequest $request){
        $this->request = $request;
        return $this->tryCatch(function (){
            return NormalMenuFoodResource::collection($this->listLogic());
        });
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function featuredMenuFoods()
    {
        return $this->tryCatch(function (){
            return NormalMenuFoodResource::collection(parent::featuredMenuFoods());
        });
    }

    public function mostPopularMenuFoods() {
        return $this->tryCatch(function (){
            return NormalMenuFoodResource::collection(parent::mostPopularMenuFoods());
        });
    }

}
