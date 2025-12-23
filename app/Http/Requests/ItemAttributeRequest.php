<?php

namespace App\Http\Requests;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemAttributeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() : bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() : array
    {
        return [
            'name'        => [
                'required',
                'string',
                'max:190',
                Rule::unique('item_attributes', 'name')
                    ->ignore($this->route('itemAttribute'))
                    ->where('branch_id', $this->input('branch_id'))
            ],
            'status'      => ['required', 'numeric', Rule::in([Status::ACTIVE, Status::INACTIVE])]
        ];
    }
}
