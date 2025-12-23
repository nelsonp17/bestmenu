<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CitySimpleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return  [
            'id'           => $this->id,
            'name'         => $this->name,
            'cod_state'   => $this->codigo_state,
            'codigo_state' => $this->codigo_state,
            'cod_country'  => $this->cod_country
        ];
    }
}

