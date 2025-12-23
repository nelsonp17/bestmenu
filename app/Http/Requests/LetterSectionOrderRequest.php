<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LetterSectionOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'item_one_order' => ['required', 'numeric'],
            'item_two_order' => ['required', 'numeric'],
        ];
    }
}
