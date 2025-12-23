<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class OfferMenuFoodRequest extends FormRequest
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

            'menu_food_id'   => [
                'required',
                'string',
                Rule::unique("offer_menu_foods", "menu_food_id")->ignore($this->route('offerMenuFood.id'))->where('offer_id', $this->route('offer.id')),
            ],
        ];
    }
}
