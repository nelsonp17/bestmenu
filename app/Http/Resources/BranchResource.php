<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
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
            "name" => $this->name,
            "email" => $this->email === null ? '' : $this->email,
            "phone" => $this->phone === null ? '' : $this->phone,
            "latitude" => $this->latitude === null ? '' : $this->latitude,
            "longitude" => $this->longitude === null ? '' : $this->longitude,
            "city" => $this->city->name,
            "state" => $this->state->name,
            "country" => $this->country->name_native,
            "city_data" => $this->city,
            "state_data" => $this->state,
            "country_data" => $this->country,
            "zip_code" => $this->zip_code,
            "address" => $this->address,
            "description" => $this->description,
            "status" => $this->status,
            "option" => $this->option,
            "is_main" => $this->is_main,
        ];
    }
}
