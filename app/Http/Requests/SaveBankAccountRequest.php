<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveBankAccountRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bank_account' => ['required', 'string', 'min:10', 'max:191'], // Ajusta min/max según tus necesidades
            'mandate_signed' => ['required', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'bank_account.required' => 'El número de cuenta bancaria es obligatorio.',
            'bank_account.string' => 'El número de cuenta bancaria debe ser una cadena de texto.',
            'bank_account.min' => 'El número de cuenta bancaria debe tener al menos :min caracteres.',
            'bank_account.max' => 'El número de cuenta bancaria no puede exceder los :max caracteres.',
            'mandate_signed.required' => 'El campo de firma del mandato es obligatorio.',
            'mandate_signed.boolean' => 'El campo de firma del mandato debe ser verdadero o falso.',
        ];
    }
}
