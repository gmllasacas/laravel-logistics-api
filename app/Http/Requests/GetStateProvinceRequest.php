<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetStateProvinceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'country_code' => 'required|string|in:US,CA',
            'search' => 'nullable|string',
        ];
    }
}
