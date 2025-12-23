<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveStripeRequest extends FormRequest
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
            'stripe_payment_method_id' => ['required', 'string', 'regex:/^pm_[a-zA-Z0-9_]+$/', 'max:191'],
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
            'stripe_payment_method_id.required' => 'El ID del método de pago de Stripe es obligatorio.',
            'stripe_payment_method_id.string' => 'El ID del método de pago de Stripe debe ser una cadena de texto.',
            'stripe_payment_method_id.regex' => 'El ID del método de pago de Stripe no tiene un formato válido.',
            'stripe_payment_method_id.max' => 'El ID del método de pago de Stripe no puede exceder los :max caracteres.',
        ];
    }
}
