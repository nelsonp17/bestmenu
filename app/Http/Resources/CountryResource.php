<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray($request)
    {
        return  [
            'id'          => $this->id,
            'cod_country' => $this->cod_country,
            'name_en'     => $this->name_en,
            'name_es'     => $this->name_es,
            'iso3'        => $this->iso3,
            'iso2'        => $this->iso2,
            'latitude'    => $this->latitude,
            'longitude'   => $this->longitude,
            'name_native' => $this->name_native,
            'states'      => $this->states,
            'enable'      => $this->enable,
        ];
    }
}
