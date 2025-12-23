<?php

namespace App\Http\Requests\Central;

use AllowDynamicProperties;
use Illuminate\Foundation\Http\FormRequest;

#[AllowDynamicProperties] class CreateSubscriptionRequest extends FormRequest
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
            'company_id' => 'required|string',
            'service_id' => 'nullable',
            'user_id' => 'nullable|string',
            'interval_days' => 'required|integer|min:1',
            'plan_name' => 'required|string',
            'total' => 'required|integer|min:1',
            'payment_method_name' => 'required|string',
            'data' => 'nullable',
//            'payment_method_id' => 'required|integer|exists:pgsql.public.payment_methods,id',
        ];
    }
}
