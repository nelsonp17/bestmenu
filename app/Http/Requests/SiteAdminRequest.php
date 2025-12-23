<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteAdminRequest extends FormRequest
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

    public function rules(): array
    {
        /**
         * eat_at_table: data.eat_at_table,
         * local_pickup: data.local_pickup,
         * reserve_table: data.reserve_table,
         * pay_reservation: data.pay_reservation,
         * online_payment: data.online_payment,
         * change_language: data.change_language,
         * default_language: data.default_language,
         */
        return [
            'eat_at_table' => ['required', 'boolean'],
            'local_pickup' => ['required', 'boolean'],
            'reserve_table' => ['required', 'boolean'],
            'pay_reservation' => ['required', 'boolean'],
            'online_payment' => ['required', 'boolean'],
            'change_language' => ['required', 'boolean'],
            'reserve_deposit' => ['required', 'boolean'],
            'deposit_amount' => ['nullable', 'string'],
            'popup_message_reservation' => ['nullable', 'string'],
            'estimated_pickup_time' => ['required', 'numeric'],

            'default_language' => ['required'],
            'default_branch' => ['required'],
            'timezone' => ['required']
        ];
    }
}
