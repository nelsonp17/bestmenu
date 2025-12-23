<?php

namespace App\Http\Resources;


use App\Enums\Status;
use App\Libraries\AppLibrary;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuFoodResource extends JsonResource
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
        $image = $this->thumb;
        return [
            "id"               => $this->id,
            "name"             => $this->name,
            "slug"             => $this->slug,
            "tax_id"           => $this->tax_id,
            "flat_price"       => AppLibrary::flatAmountFormat($this->price),
            "convert_price"    => AppLibrary::convertAmountFormat($this->price),
            "currency_price"   => AppLibrary::currencyAmountFormat($this->price),
            "price"            => $this->price,
            "item_type"        => $this->item_type,
            "is_featured"      => $this->is_featured,
            "status"           => $this->status,
            "description"      => $this->description === null ? '' : $this->description,
            "caution"          => $this->caution === null ? '' : $this->caution,
             "branches"        => $this->branches,
            "thumb"            => $image,
            "cover"            => $image,
            "preview"          => $image,
            "food_prep"        => $this->food_prep,
            "prepared_by"      => $this->prepared_by,
            "tax"              => new TaxResource($this->tax),
            "mains"            => MenuFoodMainResource::collection($this->mains),
            "starters"         => MenuFoodStarterResource::collection($this->starters),
            "salads"         => MenuFoodSaladResource::collection($this->salads),
            "drinks"           => MenuFoodDrinkResource::collection($this->drinks),
            "desserts"         => MenuFoodDessertResource::collection($this->desserts),
            "product_branches" => $this->productBranches,
//            "offer"            => SimpleOfferResource::collection(
//                $this->offer->filter(function ($offer) use ($price) {
//                    if (Carbon::now()->between($offer->start_date, $offer->end_date) && $offer->status === Status::ACTIVE) {
//                        $amount                = ($price - ($price / 100 * $offer->amount));
//                        $offer->flat_price     = AppLibrary::flatAmountFormat($amount);
//                        $offer->convert_price  = AppLibrary::convertAmountFormat($amount);
//                        $offer->currency_price = AppLibrary::currencyAmountFormat($amount);
//                        return $offer;
//                    }
//                })
//            ),
            "is_main_image"         => $this->is_main_image,
        ];
    }
}
