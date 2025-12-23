<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CentralProfileRequest extends FormRequest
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
        $id = Auth::id();
        return [
            'name' => ['required','string','max:255'],
            'username' => ['required','string','max:255',Rule::unique('users', 'username')->ignore($id)],
            'dni' => ['required','string','max:20',Rule::unique('users','dni')->ignore($id)],
            'phone' => ['required','string','max:15',Rule::unique('users','phone')->ignore($id)],
            'country_code'=> 'required|string|min:3|max:4'
        ];
    }
}
