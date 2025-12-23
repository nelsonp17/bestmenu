<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BranchRequest extends FormRequest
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
    public function rules(): array
    {

        return [
            'name' => [
                'required',
                'string',
                'max:190',
                Rule::unique("branches", "name")->ignore($this->route('branch.id'))
            ],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:20'],
            'latitude' => ['nullable', 'max:190'],
            'longitude' => ['nullable', 'max:190'],
            'zip_code' => ['required', 'numeric', 'digits_between:0,190'],
            'city_id' => ['required', 'numeric'],
            'cod_country' => ['required', 'numeric'],
            'cod_state' => ['required', 'numeric'],
            'address' => ['required', 'string', 'max:500'],
            'status' => ['required', 'numeric', 'max:24'],
            'description' => ['required', 'string', 'max:1000'],
            'option' => ['nullable', 'numeric', 'max:24'],
        ];
    }
}
