<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ZoneResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description === null ? '' : $this->description,
            'status' => $this->status,
            'thumb' => $this->thumb,
            'cover' => $this->cover,
            'branch_id' => $this->branch_id,
            'branch' => $this->branch->name, // $this->branch->name
        ];
    }
}
