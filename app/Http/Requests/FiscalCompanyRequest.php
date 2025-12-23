<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiscalCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() : bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() : array
    {
        return [
            'fiscal_company_name'         => ['required', 'string', 'max:190'],
            'fiscal_company_nif'          => ['required', 'numeric'],
            'fiscal_company_country_code' => ['required', "numeric"],
            'fiscal_company_city'         => ['required', "numeric"],
            'fiscal_company_state'        => ['required', "numeric"],
            'fiscal_company_zip_code'     => ['required', 'numeric'],
            'fiscal_company_address'      => ['required', 'string', 'max:500'],
            'fiscal_company_phone'        => ['required', 'string', 'max:20'],
            'fiscal_company_email'        => ['required', 'email', 'max:190'],
        ];
    }
}
