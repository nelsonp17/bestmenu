<?php

namespace App\Http\Resources;

use App\Models\DiningTable;
use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class ReserveResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"                 => $this->id,
            "date"               => AppLibrary::date($this->date),  
            "time"               => $this->time,
            "phone"              => $this->phone,
            "client_observation" => $this->client_observation,
            "answer"             => $this->answer,
            "state"              => $this->state,
            "pay"                => $this->pay,
            "number_diners"      => $this->number_diners,
            "item"               => $this->item,
            "user_id"            => $this->user_id,
            "user_name"          => $this->customer->name,
            "order_id"           => $this->order_id,
            'order'              => OrderResource::make($this->order),
            "dining_table_id"    => $this->dining_table_id,
            'dining_table'       => $this->diningTables(),
            'create_date'        => AppLibrary::date($this->created_at),
            'update_date'        => AppLibrary::date($this->updated_at),

        ];
    }

    public function diningTables(){
        $tables = [];
        foreach($this->dining_table_id as $id){
            $tables[] = DiningTableResource::make(DiningTable::find($id));
        }
        return $tables;
    }
}
