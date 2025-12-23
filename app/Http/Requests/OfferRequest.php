<?php

namespace App\Http\Requests;

use App\Rules\IniAmount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfferRequest extends FormRequest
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
     * @return array
     */
    public function rules(): array
    {
        return [
            'name'        => [
                'nullable',
                'string',
                'max:190'
            ],
            'amount'     => ['required', 'numeric', new IniAmount()],
            'status'     => ['required', 'numeric', 'max:24'],
            'start_date' => ['required', 'string',  'max:190'],
            'end_date'   => ['required', 'string',  'max:190'],
            'discount'   => ['required', 'numeric', 'max:100', new IniAmount()],
            'image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'start_time' => ['required', 'string',  'max:20'],
            'end_time'   => ['required', 'string',  'max:20'],
            'category_id'=> ['required', 'numeric'],
            'offert_menu_id'  => ['nullable', 'string'],
            'offert_carta_id' => ['nullable', 'string'],
            'branch_id' => ['required', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->isNotNull(request('start_date'))) {
                $validator->errors()->add('start_date', 'The start date field is required');
            }

            if (!$this->isNotNull(request('end_date'))) {
                $validator->errors()->add('end_date', 'The end date field is required');
            }

            if ($this->isNotNull(request('start_date')) && request('end_date') < request('start_date')) {
                $validator->errors()->add('end_date', 'To date can\'t be older than Start date.');
            }
            if ($this->isNotNull(request('start_date')) && $this->checkToDate()) {
                $validator->errors()->add('end_date', 'To date can\'t be older than now.');
            }
        });
    }


    private function checkToDate()
    {
        $today = strtotime(date('Y-m-d H:i:s'));
        if (strtotime(request('end_date')) < $today) {
            return true;
        }
    }

    private function isNotNull($value)
    {
        if ($value === 'null') {
            return false;
        }
        return true;
    }
}
