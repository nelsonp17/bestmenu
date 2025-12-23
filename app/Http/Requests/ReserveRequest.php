<?php

namespace App\Http\Requests;

use App\Rules\isAvailable;
use Illuminate\Foundation\Http\FormRequest;

class ReserveRequest extends FormRequest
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

    public function rules()
    {
        // requerido /opening_hour_id
        return [
            'opening_hour_id' => 'required',
            'date' => ['required', 'date', new isAvailable($this->input('opening_hour_id'))],
            'time' => 'required|string',
            'user_id' => 'required|string|exists:customers,id',
            'phone' => 'nullable|string|max:20',
            'client_observation' => 'nullable|string|max:255',
            'answer' => 'nullable|string|max:255',
            'pay' => 'required|integer',
            'state' => 'required|integer',
            'order_id' => 'nullable|exists:orders,id',
            'item' => 'array',
            'dining_table_id' => [
                'nullable',
                'array',
            ],
            'dining_table_id.*' => [
                'integer',
                'exists:dining_tables,id'
            ],
            'number_diners' => 'required|integer'
        ];
    }
}
