<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnterpriseSettingsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'no_of_reattempts' => 'nullable|integer|min:0',
            'same_day_reattempts' => 'nullable|boolean',
            'next_day_reattempts' => 'nullable|boolean',
            'reattempts_interval' => 'nullable|integer|min:0',
            'esign' => 'nullable|boolean',
            'auto_ready_for_pickup' => 'nullable|boolean',
        ];
    }
}
