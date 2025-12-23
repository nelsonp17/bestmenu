<?php

namespace App\Http\Resources;


use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuFoodDessertResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request) : array
    {
        return [
            'id'             => $this->id,
            'menu_food_id'   => $this->menu_food_id,
            'name'           => $this->name,
            'price'          => $this->price,
            "food_prep"      => $this->food_prep,
            "prepared_by"    => $this->prepared_by,
            'currency_price' => AppLibrary::currencyAmountFormat($this->price),
            'flat_price'     => AppLibrary::flatAmountFormat($this->price),
            'convert_price'  => AppLibrary::convertAmountFormat($this->price),
            'status'         => $this->status,
            "menu_food"      => optional($this->menuFood)->name,
        ];
    }
}
