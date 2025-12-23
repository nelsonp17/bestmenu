<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuFoodGeneralRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'name'        => [
                'required',
                'string',
                'max:190',
            ],
            'price'       => ['numeric','regex:/^-?\d{1,7}(\.\d{1,6})?$/', 'nullable', new IniAmount(true)],
            'status'      => ['required', 'numeric', 'max:24'],
            'food_prep'   => ['required', 'numeric', 'not_in:0'],
            'prepared_by' => ['required', 'numeric'],
        ];
    }



    protected function uniqueName(string $table, string $routeParam)
    {
        return Rule::unique($table, 'name')
            ->whereNull('deleted_at')
            ->ignore($this->route($routeParam . '.id'))
            ->where('menu_food_id', $this->route('menuFood.id'));
    }
}
