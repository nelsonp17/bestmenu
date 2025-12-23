<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:190'],
            'email' => [
                'required',
                'email',
                'max:190',
                Rule::unique("customers", "email")->ignore($this->route('customer.id'))
            ],
            'phone' => ['nullable', 'string', 'max:20',],
            'status' => ['nullable', 'numeric'],
            'city_id' => ['required', 'numeric'],
            'cod_country' => ['required', 'numeric'],
            'cod_state' => ['required', 'numeric'],
            'country_code' => ['nullable', 'string', 'max:8'],
            'address' => ['required', 'string', 'max:255'],
            'zip_code' => ['required', 'string', 'max:190'],  //['required', 'numeric', 'digits_between:0,190'],
            'nif' => [
                'required', 'string', 'max:10',
                Rule::unique("customers", "nif")->ignore($this->route('customer.id'))
            ],
        ];
    }
}
