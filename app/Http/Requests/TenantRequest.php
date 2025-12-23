<?php

namespace App\Http\Requests;

use App\Enums\StatusIn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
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
        return [
            'id' => [
                'required',
                'string',
                'max:255',
                'unique:tenants,id',
            ],
            'selectDomain' => ['required', 'string'],
            'domain' => [
                'required',
                'string',
                'max:255',
                'unique:domains,domain',
            ],
            'emailAdmin' => 'required|email|max:255',

            'dniNif' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255|unique:pgsql.core.companies,name',
            'country' => 'required|numeric|exists:pgsql.core.countries,cod_country', // Assuming you have a 'countries' table with a 'code' column
            'state' => 'required|numeric|exists:pgsql.core.states,codigo_state',   // Assuming you have a 'states' table with a 'code' column
            'city' => 'required|numeric|exists:pgsql.core.cities,id',     // Assuming you have a 'cities' table with a 'code' column
            'address' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',

            'dataTest' => 'nullable|boolean',
            'testingPhase' => 'nullable|boolean',
            'testingTime' => 'nullable|numeric',
//            'status' => [
//                'required',
//                'string',
//                Rule::in([StatusIn::ACTIVE, StatusIn::ELIMINATION_PROCESS, StatusIn::DELETED, StatusIn::MARKED_FOR_DELETION, StatusIn::EXPIRED, StatusIn::SUSPENDED]),
//            ],
        ];
    }
}
