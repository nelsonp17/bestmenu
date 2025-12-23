<?php

namespace App\Http\Resources;


use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticlesReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $price = $this->price;
        return [
            "id" => $this->id,
            "name" => $this->name,
            "tax_id" => $this->tax_id,
            "price" => $price,
            "flat_price"       => AppLibrary::flatAmountFormat($price),
            "convert_price"    => AppLibrary::convertAmountFormat($price),
            "currency_price"   => AppLibrary::currencyAmountFormat($price),
            "is_featured" => $this->is_featured,
            "status" => $this->status,
            "description" => $this->description === null ? '' : $this->description,
            "caution" => $this->caution === null ? '' : $this->caution,
            "order" => $this->orders->count(),
            "tax" => new TaxResource($this->tax),

        ];
    }
}
