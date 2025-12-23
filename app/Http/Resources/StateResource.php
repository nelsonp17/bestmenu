<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StateResource extends JsonResource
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
            'id'          => $this->id,
            'name'        => $this->name,
            'state_code'  => $this->state_code,
            'latitude'    => $this->latitude,
            'longitude'   => $this->longitude,
            'codigo_state'=> $this->codigo_state,
            'cod_state'=> $this->codigo_state,
            'cod_country' => $this->cod_country,
            'cities'      => $this->cities
        ];
    }
}
