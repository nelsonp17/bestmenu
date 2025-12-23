<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class SimpleUserResource extends JsonResource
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
            "id"           => $this->id,
            "email"        => $this->email,
            "status"       => $this->status,
            "name"       => $this->name,
            "username"       => $this->username,
            "phone"       => $this->phone,
            "country_code"       => $this->country_code,
            "dni"       => $this->dni,
            "email_verified" => $this->email_verified,
        ];
    }
}
