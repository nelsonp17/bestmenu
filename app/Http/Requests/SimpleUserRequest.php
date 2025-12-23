<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SimpleUserRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        {
            return [
                'email'     => [
                    'required',
                    'email',
                    'max:190',
                    Rule::unique("users", "email")->ignore($this->route('user.id'))
                ],
                'password'  => [
                    $this->route('user.id') ? 'nullable' : 'nullable',
                    'string',
                    'min:6',
                    'confirmed'
                ],
                'password_confirmation' => [$this->route('user.id') ? 'nullable' : 'nullable', 'string', 'min:6'],
            ];
        }
    }
}
