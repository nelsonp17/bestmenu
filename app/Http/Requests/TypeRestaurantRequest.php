<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TypeRestaurantRequest extends FormRequest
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


    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => filter_var($this->input('status'), FILTER_VALIDATE_BOOLEAN),
        ]);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        // if ($this->method() === 'post' && $this->route('type_restaurant')) {
        //     $this->setMethod('PATCH');
        // }
        $rules = [
            'name'        => [
                'required',
                'string',
                'max:190',
                Rule::unique("pgsql.core.type_restaurant", "name")->ignore($this->route('type_restaurant'))
            ],
            'description' => ['nullable', 'string', 'max:900'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status'      => ['required', 'boolean'],
        ];

        // if($this->method() == 'PUT' || $this->method() === "PATCH"){
        //     $rules['name'] = ['nullable', 'string', 'max:190',Rule::unique("pgsql.core.type_restaurant", "name")->ignore($this->route('type_restaurant'))];
        // }else if()


        return $rules;
    }
}
