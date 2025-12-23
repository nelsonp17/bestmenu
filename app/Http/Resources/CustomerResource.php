<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            "id" => $this->id,
            "status" => $this->status,
            "name" => $this->name,
            'nif' => $this->nif,
            'address' => $this->address,
            "city_id" => $this->city_id,
            "cod_country" => $this->cod_country,
            "cod_state" => $this->cod_state,
            "country" => $this->country,
            "state" => $this->state,
            "city" => $this->city,
            "zip_code" => $this->zip_code,
            "country_code" => $this->country_code,
            "phone" => $this->phone === null ? '' : $this->phone,
            "email" => $this->email,
        ];
    }
}
