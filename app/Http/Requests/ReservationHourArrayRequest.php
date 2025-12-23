<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationHourArrayRequest extends FormRequest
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
            '*.day_of_week' => [ 'required', 'string', 'max:10' ],
            '*.is_active' => [ 'required', 'boolean'],
            '*.reservation_times' => ['nullable', 'array'],
            '*.expiration_time' => ['nullable', 'numeric'],
            '*.opening_hour_id' => ['required'],
        ];
    }
}
