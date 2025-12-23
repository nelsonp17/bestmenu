<?php

namespace App\Http\Requests;

use App\Models\BusinessDay;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessDayArrayRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            '*.code'   => ['required', 'numeric', 'not_in:0'],
            '*.labor'  => ['required']
        ];
    }
}
