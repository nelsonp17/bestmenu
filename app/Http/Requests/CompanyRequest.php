<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules =  [
            'name' => ['required', 'string', 'max:190', Rule::unique("companies", "name")->ignore($this->route('companies.id'))],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'nif' => ['required', 'string', 'max:20', Rule::unique("companies", "nif")->ignore($this->route('companies.id'))],
            'zip_code' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'cod_country' => ['required', 'integer'], //, 'exists:contries'
            'cod_state' => ['required', 'integer'], //, 'exists:states'
            'city_id' => ['required', 'integer'], //, 'exists:cities'
        ];
        if(isset($this->is_update) || $this->method() == 'PUT' || $this->method() == 'PATCH'){
            $rules['nif'] = ['required', 'string', 'max:20'];
            $rules['name'] = ['required', 'string', 'max:190'];
        }

        return $rules;
    }
}
