<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FrequentQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'question'=> ['required','string','max:200','min:10',Rule::unique('frequent_questions')->ignore($this->route('frequent_question'))],
            'answer'=> 'required|string|max:500|min:10',
        ];
    }
}
