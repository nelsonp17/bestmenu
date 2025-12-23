<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateNotificationForTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        // Reglas base que aplican a todos los métodos, a menos que se sobrescriban
        $rules = [
            'message' => 'required|string|max:500',
        ];

        // Si la petición es POST, añadimos o modificamos reglas específicas
        if ($this->isMethod('POST')) {
            $postSpecificRules = [
                'selected_tenants'   => 'required|array',
                'selected_tenants.*' => 'string',
                'fiscalData'         => 'nullable|boolean',
            ];
            $rules = array_merge($rules, $postSpecificRules);
        }


        return $rules;
    }
}
