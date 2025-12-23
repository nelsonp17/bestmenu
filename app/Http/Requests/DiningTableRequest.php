<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use function PHPUnit\Framework\isArray;

class DiningTableRequest extends FormRequest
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
            'zone_id'           => ['string'],
            'zone_stool_id'     => ['string'],
            'description'       => ['nullable', 'string', 'max:255'],
            'maximum_capacity'  => ['required', 'numeric'],
            'minimum_capacity'  => ['required', 'numeric'],
            'join'              => ['required', 'numeric'],

        ];
    }
}
