<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DinerRequest extends FormRequest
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
        return [
            'name'         => ['required', 'string', 'max:190'],
            'email'        => [
                'required',
                'email',
                'max:190',
                Rule::unique("diners", "email")->ignore($this->route('diner.id'))
            ],
            'phone'        => ['nullable', 'string', 'max:20',],
            'status'       => ['nullable', 'numeric'],
            'country'      => ['required', 'string',  'max:255'],
            'province'     => ['required', 'string',  'max:255'],
            'population'   => ['required', 'string',  'max:255'],
            'address'      => ['required', 'string',  'max:255'],
            'zip_code'     => ['required', 'string',  'max:190'], 
            'nif'          => [
                'required', 'string',  'max:10',
                Rule::unique("diners", "nif")->ignore($this->route('diner.id'))
            ],
            'password'              => [
                $this->route('diner.id') ? 'nullable' : 'required',
                'string',
                'min:6',
                'confirmed'
            ],
            'password_confirmation' => [$this->route('diner.id') ? 'nullable' : 'required', 'string', 'min:6'],
        ];
    }
}
