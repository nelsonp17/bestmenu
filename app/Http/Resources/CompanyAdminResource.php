<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyAdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id"                    => $this->id,
            "tax_name"              => $this->tax_name,
            "email"                 => $this->email,
            "phone"                 => $this->phone,
            "website"               => $this->website,
            "nif"                   => $this->nif,
            "city_id"               => $this->city_id,
            'city_name'             => $this->city->name,
            "codigo_state"          => $this->codigo_state,
            "state_name"            => $this->state->name, 
            "cod_country"           => $this->cod_country,
            'country_name_en'       => $this->country->name_en,
            'country_name_es'       => $this->country->name_es,
            'country_name_native'   => $this->country->name_native,
            "zip_code"              => $this->zip_code,
            "address"               => $this->address,
        ];
    }
}