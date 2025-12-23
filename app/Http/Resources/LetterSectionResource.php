<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LetterSectionResource extends JsonResource
{
    public function toArray($request) : array
    {
        $image = $this->firstImage();
//        dd($this->firstImage());
//        $image_string = $image ? $image->url_default : $image->getUrl(); // Asigna null
        $array = [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description === null ? '' : $this->description,
            'status'      => $this->status,
            'image'       => $image,
            'order'       => $this->order,
        ];

        if($this->show_letters !== null){
            $array['items'] = $this->items;
        }
        return $array;
    }
}
