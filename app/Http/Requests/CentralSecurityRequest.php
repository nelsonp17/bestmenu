<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CentralSecurityRequest extends FormRequest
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

        $passwordRules = (new PasswordRequest())->rules();
        $securityRules = [
            'email' => ['required','email','max:255',Rule::unique('users','phone')->ignore(Auth::id())],

        ];
        return array_merge($securityRules,$passwordRules);
    }


    public function withValidator($validator){
        $originalRequest = new PasswordRequest();
        $originalRequest->withValidator($validator);
    }
}
