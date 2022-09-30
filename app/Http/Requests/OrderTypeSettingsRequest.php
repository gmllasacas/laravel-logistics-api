<?php

namespace App\Http\Requests;

use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;

class OrderTypeSettingsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'types' => 'required|array',
            'types.*' => 'required|string|in:' . implode(',', Delivery::TYPE),
        ];
    }
}
