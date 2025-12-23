<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class MenuFoodDessertRequest extends MenuFoodGeneralRequest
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
        $generalRules = parent::rules();
        $generalRules['name']= array_merge($generalRules['name'],
        [
            // Rule::unique("menu_food_salads", "name")->whereNull('deleted_at')->ignore($this->route('menuFoodSalad.id'))->where('menu_food_id', $this->route('menuFood.id'))
            $this->uniqueName('menu_food_desserts','menuFoodDessert')
        ]);
   
        return $generalRules;
        // return [
        //     'name'        => [
        //         'required',
        //         'string',
        //         'max:190',
        //         Rule::unique("menu_food_desserts", "name")->whereNull('deleted_at')->ignore($this->route('menuFoodDessert.id'))->where('menu_food_id', $this->route('menuFood.id')),
        //     ],
        //     'price'       => ['numeric', 'nullable', new IniAmount(true)], //[new IniAmount(true)],
        //     'status'      => ['required', 'numeric', 'max:24'],
        //     'food_prep'   => ['required', 'numeric', 'not_in:0'],
        //     'prepared_by' => ['required', 'numeric'],
        // ];
    }
}
