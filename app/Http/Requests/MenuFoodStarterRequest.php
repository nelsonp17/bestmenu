<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class MenuFoodStarterRequest extends MenuFoodGeneralRequest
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
            $this->uniqueName('menu_food_starters','menuFoodStarter')
        ]);
   
        return $generalRules;
        // return [
        //     'name'        => [
        //         'required',
        //         'string',
        //         'max:190',
        //         Rule::unique("menu_food_starters", "name")->whereNull('deleted_at')->ignore($this->route('menuFoodStarter.id'))->where('menu_food_id', $this->route('menuFood.id')),
        //     ],
        //     'price'       => ['numeric', 'nullable', new IniAmount(true)], //[new IniAmount(true)],
        //     'status'      => ['required', 'numeric', 'max:24'],
        //     'food_prep'   => ['required', 'numeric', 'not_in:0'],
        //     'prepared_by' => ['required', 'numeric'],
        // ];
    }
}
