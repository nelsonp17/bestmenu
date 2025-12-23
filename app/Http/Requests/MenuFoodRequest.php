<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuFoodRequest extends FormRequest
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
        $rules = [
            'name'            => [
                'required',
                'string',
                'max:190',
                // Rule::unique("menu_foods", "name")->whereNull('deleted_at')->ignore($this->route('menuFood.id'))
            ],
            'tax_id'           => ['required', 'string'],
            //'item_type'        => ['required', 'numeric', 'not_in:0'],
            'price'            => ['required', new IniAmount()],
//            'is_featured'      => ['nullable', 'boolean'],
            'description'      => ['nullable', 'string', 'max:5000'],
            'caution'          => ['nullable', 'string', 'max:5000'],
            'status'           => ['required', 'numeric'],
            //'order'            => ['required', 'numeric'],
            'variations'       => ['nullable', 'json'],
            'image'            => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            //'food_prep'        => ['required', 'numeric'],
            'prepared_by'      => ['nullable', 'numeric'],
            // Campo para la lógica de sucursales (0 = todas las sucursales existentes, ID específico = solo esa sucursal)
            'branch_id'        => ['nullable', 'string'],
        ];

        if($this->method() == 'PUT' || $this->method() == 'PATCH'){
            $rules = [
                'name'            => [
                    'required',
                    'string',
                    'max:190',
                    // Rule::unique("menu_foods", "name")->whereNull('deleted_at')->ignore($this->route('menuFood.id'))
                ],
                'tax_id'           => ['nullable', 'string'],
                'price'            => ['required', new IniAmount()],
//                'is_featured'      => ['required', 'boolean'],
                'description'      => ['nullable', 'string', 'max:5000'],
                'caution'          => ['nullable', 'string', 'max:5000'],
                'status'           => ['required', 'numeric', 'max:24'],
                'branches'         => ['required', 'array']
            ];
        }

        return $rules;
    }

    public function attributes()
    {
        return [
//            'menu_food_category_id' => strtolower(trans('all.label.menu_food_category_id')),
            'tax_id'           => strtolower(trans('all.label.tax_id')),
        ];
    }
}
