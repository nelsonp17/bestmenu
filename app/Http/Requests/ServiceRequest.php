<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'billing_cycle' => 'required|max:255', // Podrías usar 'in:monthly,yearly,etc.' si tienes valores específicos
            'trial_period' => 'sometimes|boolean', // 'sometimes' significa que solo se valida si está presente
            'trial_duration' => 'nullable|integer|min:0|required_if:trial_period,true', // 'nullable' si puede ser nulo, 'required_if:trial_period,true' si es obligatorio cuando trial_period es true
            'is_test_instance' => 'sometimes|boolean',
            'plan' => 'required', // Valida que sea una cadena JSON válida
            'term' => 'required|string|max:255',
            'data' => 'required', // Valida que sea una cadena JSON válida
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del servicio es obligatorio.',
            'name.string' => 'El nombre del servicio debe ser una cadena de texto.',
            'name.max' => 'El nombre del servicio no puede exceder los 255 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser una cadena de texto.',
            'billing_cycle.required' => 'El ciclo de facturación es obligatorio.',
            'billing_cycle.string' => 'El ciclo de facturación debe ser una cadena de texto.',
            'trial_period.boolean' => 'El campo período de prueba debe ser verdadero o falso.',
            'trial_duration.integer' => 'La duración del período de prueba debe ser un número entero.',
            'trial_duration.min' => 'La duración del período de prueba no puede ser negativa.',
            'is_test_instance.boolean' => 'El campo instancia de prueba debe ser verdadero o falso.',
            'plan.required' => 'El plan es obligatorio.',
//            'plan.json' => 'El plan debe ser un JSON válido.',
            'term.required' => 'Los términos son obligatorios.',
            'term.string' => 'Los términos deben ser una cadena de texto.',
            'data.required' => 'Los datos son obligatorios.',
//            'data.json' => 'Los datos deben ser un JSON válido.',
        ];
    }
}
