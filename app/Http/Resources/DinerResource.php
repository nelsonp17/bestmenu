<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
class DinerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"           => $this->id,
            "status"       => $this->status,
            "name"         => $this->name,
            'nif'          => $this->nif,
            'address'      => $this->address,
            "country"      => $this->country,
            "province"     => $this->province,
            "population"   => $this->population,
            "zip_code"     => $this->zip_code,
            "phone"        => $this->phone === null ? '' : $this->phone,
            "email"        => $this->email,
        ];
    }
}
