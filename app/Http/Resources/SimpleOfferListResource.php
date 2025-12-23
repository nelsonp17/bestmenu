<?php

namespace App\Http\Resources;


use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class SimpleOfferListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'amount'             => $this->amount === null ? 0 : $this->amount,
            "flat_amount"        => $this->amount,
            "flat_amount_with_discount" => $this->amount - ($this->amount * ($this->discount ?? 0) / 100),
            "convert_amount"     => $this->amount - ($this->amount * ($this->discount ?? 0) / 100),
            'convert_start_date' => $this->start_datetime ? AppLibrary::time($this->start_datetime).', '.AppLibrary::date($this->start_datetime) : null,
            'convert_end_date'   => $this->end_datetime ? AppLibrary::time($this->end_datetime).', '.AppLibrary::date($this->end_datetime) : null,
            'start_date'         => $this->start_datetime ? AppLibrary::date($this->start_datetime) : null,
            'end_date'           => $this->end_datetime ? AppLibrary::date($this->end_datetime) : null,
            'start_time'         => $this->start_datetime ? AppLibrary::time($this->start_datetime) : null,
            'end_time'           => $this->end_datetime ? AppLibrary::time($this->end_datetime) : null,
            'status'             => $this->status,
            'image'              => $this->cover,
            'discount'           => $this->discount === null ? 0 : $this->discount,
            'applies_to'         => $this->applies_to,
            'menu_food_id'       => $this->menu_food_id,
            'item_id'            => $this->item_id,
            'category_id'        => $this->item_id ? 1 : ($this->menu_food_id ? 2 : null),
            'offert_menu_id'     => $this->menu_food_id,
            'offert_carta_id'    => $this->item_id
        ];
    }
}
