<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessDayRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'code'   => ['required', 'numeric', 'not_in:0'],
            'name' => [
                'required',
                'string',
                'max:10',
                Rule::unique("business_days", "name")->ignore($this->route('businessday.id'))
            ],
            'status' => ['required', 'numeric', 'max:24'],
            'labor'  => ['required']
        ];
    }
}
