<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateEmailRequest extends FormRequest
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
        $rules = [
            'slug' => 'required',
            'category' => 'max:255',
        ];

        if ($this->method() == 'POST') {
            $rules['template_id'] = 'required|unique:template_emails,template_id';
            $rules['name_unique'] = 'required|unique:template_emails,name_unique';
        }
        return $rules;
    }
}
