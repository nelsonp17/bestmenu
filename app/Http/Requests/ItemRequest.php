<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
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
        $rules =  [
            'name' => [
                'required',
                'string',
                'max:190',
//                Rule::unique("items", "name")->whereNull('deleted_at')->ignore($this->route('item.id'))
            ],
            'tax_id' => ['required', 'string'],
            //'item_type' => ['required', 'numeric', 'not_in:0'],
            'price' => ['required', new IniAmount()],
            // 'is_featured' => ['required', 'numeric'],
            'description' => ['nullable', 'string', 'max:5000'],
            'caution' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'numeric'],
            //'order' => ['required', 'numeric'],
            'variations' => ['nullable', 'json'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'food_prep' => ['required', 'numeric', 'not_in:0'],
            'prepared_by' => ['required', 'numeric'],
            'letter_section_id' => ['required', 'string'],
            'branches' => ['nullable', 'array'],
            // Campo para la lógica de sucursales (0 = todas las sucursales existentes, ID específico = solo esa sucursal)
            'branch_id' => ['nullable', 'string'],
        ];

        if (!$this->is_update) {
            $rules = [
                'name' => [
                    'required',
                    'string',
                    'max:190',
//                    Rule::unique("items", "name")->whereNull('deleted_at')->ignore($this->route('item.id'))
                ],
                'tax_id' => ['required', 'string'],
                'price' => ['required', new IniAmount()],
                // 'is_featured' => ['required', 'numeric', 'not_in:0'],
                'description' => ['nullable', 'string', 'max:5000'],
                'caution' => ['nullable', 'string', 'max:5000'],
                'status' => ['required', 'numeric', 'max:24'],
                //'order' => ['nullable', 'numeric'],
                'letter_section_id' => ['required', 'string'],
                'food_prep' => ['required', 'numeric', 'not_in:0'],
                'prepared_by' => ['required', 'numeric'],
                //'item_type' => ['nullable', 'numeric', 'not_in:0'],
                'variations' => ['nullable', 'json'],
                // 'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                // Campo para la lógica de sucursales (0 = todas las sucursales existentes, ID específico = solo esa sucursal)
                'branch_id' => ['nullable', 'string'],
            ];
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'item_category_id' => strtolower(trans('all.label.item_category_id')),
            'letter_section_id' => strtolower(trans('all.label.letter_section_id')),
            'tax_id' => strtolower(trans('all.label.tax_id')),
        ];
    }
}
