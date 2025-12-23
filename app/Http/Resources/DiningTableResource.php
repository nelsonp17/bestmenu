<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class DiningTableResource extends JsonResource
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
            "tenant_id" => tenancy()->tenant->id,
            "table_number" => $this->table_number,
            "maximum_capacity" => $this->maximum_capacity,
            "minimum_capacity" => $this->minimum_capacity,
            "branch_id" => optional($this->zone)->branch_id,
            "branch_name" => optional($this->zone->branch)->name,
            "status" => $this->status,
            "branch_address" => optional($this->zone->branch)->address,
            "branch_phone" => optional($this->zone->branch)->phone,
            "join" => $this->join,
            "zone_id" => $this->zone_id,
            "zone_name" => $this->zone->name,
            "mesa_zona_name" => $this->table_number . ' - ' . $this->zone->name,
            "zone_status" => $this->zone->status,
            'description' => $this->description,
            "waiter" => $this->users,
            "statuses" => $this->statuses,
        ];
    }
}
