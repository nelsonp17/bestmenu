<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaxRequest extends FormRequest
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
            'name'              => [
                'required',
                'string',
                'max:20',
                Rule::unique("pgsql.core.taxes", "name")->ignore($this->route('tax'))
            ],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'status'   => ['required', 'boolean'],
        ];
    }
}
