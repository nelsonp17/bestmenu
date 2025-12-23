<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class MenuFoodSaladRequest extends MenuFoodGeneralRequest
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
            $this->uniqueName('menu_food_salads','menuFoodSalad')
        ]);
   
        return $generalRules;
    }
}
