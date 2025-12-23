<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoolRequest extends FormRequest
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
            'table_number'      => [
                'required',
                'integer',
            ],
            'status'            => ['required', 'numeric', 'max:24'],
            'zone_stool_id'     => ['required', 'string'],
            'description'       => ['nullable', 'string', 'max:255'],
            'maximum_capacity'  => ['nullable', 'numeric'],
            'minimum_capacity'  => ['nullable', 'numeric'],
            'join'              => ['required', 'numeric'],
        ];
    }

}
