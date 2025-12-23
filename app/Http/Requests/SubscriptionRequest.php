<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Importante para reglas como 'in' y 'exists'

class SubscriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Cambia esto según tu lógica de autorización si es necesario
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
            'id' => ['nullable'], // Podría ser 0 para creación o nulo si no se envía
            'bank_account' => ['nullable', 'string', 'max:191'], // Ajusta el max según necesidad
            'method_payment' => [
                'required',
                'string',
                Rule::in(['Domiciliación bancaria', 'Paypal', 'Stripe']) // Ejemplo de métodos de pago
            ],
            'mandate' => ['nullable', 'string', 'max:191'],
            'amount' => ['required', 'numeric', 'min:0'], // El monto debe ser numérico y no negativo
            'payment_date' => ['required', 'date_format:Y-m-d'], // Formato de fecha AAAA-MM-DD
            'transaction_id' => ['nullable', 'string', 'max:191'],
            'company_id' => ['required', 'string', 'exists:pgsql.core.companies,id'], // Debe existir en la tabla 'companies'

            'selected_service_ids' => ['required', 'array', 'min:1'], // Debe ser un array con al menos un elemento
            'selected_service_ids.*' => ['required', 'integer', 'exists:services,id'], // Cada ID debe ser entero y existir en la tabla 'services'

            'service_specific_billing_cycles' => ['required', 'array', 'min:1'], // Debe ser un array (objeto en JSON) con al menos una entrada
            'service_specific_billing_cycles.*' => [
                'required',
                'string',
                Rule::in(['1 month', '3 months', '6 months', '1 year']) // Ciclos de facturación permitidos
            ],

            'plans' => ['required', 'array', 'min:1'], // Debe ser un array (objeto en JSON) con al menos una entrada
            'plans.*' => ['required', 'string', 'max:100'], // Nombre del plan, ajusta el max
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Solo proceder si los campos base son arrays válidos
            if ($validator->errors()->has('selected_service_ids') ||
                $validator->errors()->has('service_specific_billing_cycles') ||
                $validator->errors()->has('plans')) {
                return;
            }

            $selectedServiceIds = $this->input('selected_service_ids', []); // Ya validado como array y min:1
            $billingCycles = $this->input('service_specific_billing_cycles', []); // Ya validado como array y min:1
            $plans = $this->input('plans', []); // Ya validado como array y min:1

            // 1. Verificar que cada ID en selected_service_ids tenga una entrada en billingCycles y plans
            foreach ($selectedServiceIds as $serviceId) {
                $serviceIdStr = (string) $serviceId; // Las claves de los arrays asociativos (objetos JSON) son strings

                if (!array_key_exists($serviceIdStr, $billingCycles)) {
                    $validator->errors()->add(
                        "service_specific_billing_cycles",
                        "Falta el ciclo de facturación para el servicio con ID: {$serviceId}."
                    );
                }
                if (!array_key_exists($serviceIdStr, $plans)) {
                    $validator->errors()->add(
                        "plans",
                        "Falta el plan para el servicio con ID: {$serviceId}."
                    );
                }
            }

            // 2. Verificar que todas las claves en billingCycles existan en selected_service_ids
            foreach (array_keys($billingCycles) as $billingCycleKey) {
                // Convertir la clave (string) a entero para comparar con los IDs numéricos
                if (!in_array((int)$billingCycleKey, $selectedServiceIds, true)) {
                     $validator->errors()->add(
                        "service_specific_billing_cycles",
                        "El ID de servicio '{$billingCycleKey}' en los ciclos de facturación no se encuentra entre los servicios seleccionados."
                    );
                }
            }

            // 3. Verificar que todas las claves en plans existan en selected_service_ids
            foreach (array_keys($plans) as $planKey) {
                if (!in_array((int)$planKey, $selectedServiceIds, true)) {
                     $validator->errors()->add(
                        "plans",
                        "El ID de servicio '{$planKey}' en los planes no se encuentra entre los servicios seleccionados."
                    );
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'company_id.exists' => 'La compañía seleccionada no es válida.',
            'selected_service_ids.*.exists' => 'Uno o más servicios seleccionados no son válidos.',
            'service_specific_billing_cycles.*.in' => 'Uno o más ciclos de facturación seleccionados no son válidos.',
            // Puedes agregar más mensajes personalizados aquí
        ];
    }
}
