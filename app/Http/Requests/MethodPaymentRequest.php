<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MethodPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'   => ['present', 'array'],
            'name.*' => ['required', 'string', 'max:255']
        ];
    }
}
