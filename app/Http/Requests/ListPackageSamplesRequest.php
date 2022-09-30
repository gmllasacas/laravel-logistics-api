<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListPackageSamplesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'search' => 'nullable|string',
        ];
    }
}
