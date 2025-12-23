<?php

namespace App\Http\Resources;


use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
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
            "slug"               => $this->slug,
            'amount'             => $this->amount ?? 0,
            "flat_amount"        => $this->amount,
            "flat_amount_with_discount" => AppLibrary::flatAmountFormat($this->amount - ($this->amount * ($this->discount ?? 0) / 100)),
            "convert_amount"     => AppLibrary::convertAmountFormat($this->amount - ($this->amount * ($this->discount ?? 0) / 100)),
            'status'             => $this->status,
            'image'              => $this->cover,
            'convert_start_date' => $this->start_datetime ? AppLibrary::time($this->start_datetime).', '.AppLibrary::date($this->start_datetime) : null,
            'convert_end_date'   => $this->end_datetime ? AppLibrary::time($this->end_datetime).', '.AppLibrary::date($this->end_datetime) : null,
            'start_date'         => $this->start_datetime ? AppLibrary::date($this->start_datetime) : null,
            'end_date'           => $this->end_datetime ? AppLibrary::date($this->end_datetime) : null,
            'start_time'         => $this->start_datetime ? AppLibrary::time($this->start_datetime) : null,
            'end_time'           => $this->end_datetime ? AppLibrary::time($this->end_datetime) : null,
            'discount'           => $this->discount ?? 0,
            'items'              => $this->items,
            'applies_to'         => $this->applies_to,
            'category_id'        => $this->item_id ? 1 : ($this->menu_food_id ? 2 : null),
            'offert_menu_id'     => $this->menu_food_id,
            'offert_carta_id'    => $this->item_id

        ];
    }
}
