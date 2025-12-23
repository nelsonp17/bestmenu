<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class FicalCompanyResource extends JsonResource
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
     * @return array
     */
    public function toArray($request) : array
    {
        return [
            "fiscal_company_name"           => $this->info['fiscal_company_name'] ?? "",
            "fiscal_company_nif"            => $this->info['fiscal_company_nif'] ?? "",
            "fiscal_company_country_code"   => $this->info['fiscal_company_country_code'] ?? "",
            "fiscal_company_city"           => $this->info['fiscal_company_city'] ?? "",
            "fiscal_company_state"          => $this->info['fiscal_company_state'] ?? "",
            "fiscal_company_zip_code"       => $this->info['fiscal_company_zip_code'] ?? "",
            "fiscal_company_address"        => $this->info['fiscal_company_address'] ?? "",
            "fiscal_company_phone"          => $this->info['fiscal_company_phone'] ?? "",
            "fiscal_company_email"          => $this->info['fiscal_company_email'] ?? "",
        ];
    }

}
