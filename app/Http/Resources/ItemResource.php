<?php

namespace App\Http\Resources;


use App\Enums\Status;
use App\Libraries\AppLibrary;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
//        $price = $this->price;
        $letter_section_id = null;
        try{
            if(isset($this->letter->section)){
                $letter_section_id = $this->letter->section->id;
            }

        }catch (Exception $exception){

        }
        $image =$this->thumb;
        // Algunos datos han sido comentados debido a una carga excesiva de uso de recursos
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
            "is_main_image"         => $this->is_main_image,
            "letter_section_id" => $letter_section_id,
            "letter_section" => ($this->letter == null) ? null : $this->letterSection( $this->letter->section ),
            "tax"              => new TaxResource($this->tax),
            "variations"       => $this->variations->groupBy('item_attribute_id'),
            "itemAttributes"   => ItemAttributeResource::collection($this->itemAttributeList($this->variations)),
            "extras"           => ItemExtraResource::collection($this->extras),
            "addons"           => ItemAddonResource::collection($this->addons),
            "product_branches" => $this->productBranches,
        ];
    }

    private function itemAttributeList($variations)
    {
        $array = [];
        foreach ($variations as $b) {
            if (!isset($array[$b->itemAttribute->id])) {
                $array[$b->itemAttribute->id] = (object)[
                    'id'     => $b->itemAttribute->id,
                    'name'   => $b->itemAttribute->name,
                    'status' => $b->itemAttribute->status
                ];
            }
        }
        return collect($array);
    }

    private function letterSection($b){
        if($b==null){
            return null;
        }
        return collect([
            'id'     => $b->id,
            'name'   => $b->name,
            'status' => $b->status,
            'order' => $b->order,
            'image' => $b->firstImage(),
        ]);
    }
}
