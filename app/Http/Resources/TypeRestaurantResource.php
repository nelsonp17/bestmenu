<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class TypeRestaurantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request) : array
    {
        $image = $this->thumb;
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description === null ? '' : $this->description,
            'status'      => $this->status,
            'thumb'       => $image,
            'cover'       => $image
        ];
    }
}
