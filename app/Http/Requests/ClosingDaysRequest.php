<?php

namespace App\Http\Requests;

use App\Http\Controllers\SettingController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ClosingDaysRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
//        $branchId = Auth::user()->branch_id;
//        if (Auth::user()->branch_id == 0) {
//            $branchId = SettingController::get('site','site_default_branch');
//        }

        return [

            'date'  => [
                'required',
                'date',
//                Rule::unique('closing_days', 'date')->where(function ($query) use ($branchId ) {
//                    return $query->where('branch_id', $branchId );
//                })
            ],
            'color'     => ['required','string'],
            'branch_id' => ['nullable','string']

        ];
    }
}
