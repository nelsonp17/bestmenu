<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SiteAdminResource extends JsonResource
{

    public $info;

    public function __construct($info)
    {
        parent::__construct($info);
        $this->info = $info;
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request): array
    {
        /**
         * eat_at_table: data.eat_at_table,
         * local_pickup: data.local_pickup,
         * reserve_table: data.reserve_table,
         * pay_reservation: data.pay_reservation,
         * online_payment: data.online_payment,
         * change_language: data.change_language,
         * default_language: data.default_language,
         */
        return [
            "eat_at_table" => $this->config['eat_at_table'],
            "local_pickup" => $this->config['local_pickup'],
            "reserve_table" => $this->config['reserve_table'],
            "pay_reservation" => $this->config['pay_reservation'],
            "online_payment" => $this->config['online_payment'],
            "change_language" => $this->config['change_language'],
            "default_language" => $this->config['default_language'],
            "default_branch" => $this->config['default_branch'],
            "reserve_deposit" => $this->config['reserve_deposit'],
            "deposit_amount" => $this->config['deposit_amount'],
            "popup_message_reservation" => $this->config['popup_message_reservation'] ?? '',
            "estimated_pickup_time" => $this->config['estimated_pickup_time'] ?? 2,
            "branch" => $this->branch->name,
            "branch_id" => $this->branch_id,
            "timezone" =>  $this->config['timezone'],

        ];
    }
}
