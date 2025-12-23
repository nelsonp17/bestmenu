<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePaypalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Ajusta la lógica de autorización si es necesario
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
            'paypal_email' => ['required', 'string', 'email', 'max:191'],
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
            'paypal_email.required' => 'El correo electrónico de PayPal es obligatorio.',
            'paypal_email.string' => 'El correo electrónico de PayPal debe ser una cadena de texto.',
            'paypal_email.email' => 'El correo electrónico de PayPal debe ser una dirección de correo válida.',
            'paypal_email.max' => 'El correo electrónico de PayPal no puede exceder los :max caracteres.',
        ];
    }
}
