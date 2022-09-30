<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferencesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'customer_email' => 'nullable|boolean',
            'customer_sms' => 'nullable|boolean',
            'customer_voice' => 'nullable|boolean',
            'customer_account' => 'nullable|boolean',
            'customer_marketing' => 'nullable|boolean',
            'consignee_email' => 'nullable|boolean',
            'consignee_sms' => 'nullable|boolean',
            'consignee_voice' => 'nullable|boolean',
        ];
    }
}
