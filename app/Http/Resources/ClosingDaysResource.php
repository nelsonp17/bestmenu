<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClosingDaysResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'date'      => $this->date,
            'color'     => $this->color,
            'branch_id' => $this->branch_id
        ];
    }
}
