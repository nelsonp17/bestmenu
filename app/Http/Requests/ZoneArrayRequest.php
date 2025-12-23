<?php

namespace App\Http\Requests;

use App\Models\Zone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ZoneArrayRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            '*.name'  => [
                'required',
                'string',
                'max:50',
                function ($attribute, $value, $fail) {
                    $data = $this->input();
                    $count = count($data);
                    $uniqueCount = count(array_unique(array_map(function ($item) {
                        return $item['name'];
                    }, $data)));

                    if ($count !== $uniqueCount) {
                        $fail("There are duplicates of the name");
                    }
                },
                function ($attribute, $value, $fail) {
                    $data = $this->input();
                    $duplicates = [];

                    foreach ($data as $zone) {
                        $query = Zone::where('name', $zone['name']);
                        if (isset($zone['id'])) {
                            $query->where('id', '!=', $zone['id']);
                        }
                        if ($query->exists()) {
                            $duplicates[] = $zone['name'];
                        }
                    }

                    if (!empty($duplicates)) {
                        $fail("The following names are already taken: " . implode(', ', $duplicates));
                    }
                }
            ],
        ];
    }
}
