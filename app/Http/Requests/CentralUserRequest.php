<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CentralUserRequest extends FormRequest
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

        $uniqueExceptSelfRow = Rule::unique("users", "email")->ignore($this->route('user'));
        $rules = [
            'name' => ['required','string','max:255'],
            'username' => ['required','string','max:255',$uniqueExceptSelfRow],
            'dni' => ['required','string','max:20',$uniqueExceptSelfRow],
            'phone' => ['required','string','max:15',$uniqueExceptSelfRow],
            'country_code'=> ['required','string','min:3','max:4'],
            'email' => ['required','email','max:255',$uniqueExceptSelfRow],
        ];

        if($this->method() == 'POST'){
            $rules['password'] = ['string','min:6','required'];
        }
        return $rules;
    }
}
