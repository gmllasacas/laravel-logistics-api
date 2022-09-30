<?php

namespace App\Http\Requests;

use App\Models\DeliveryStatus;
use App\Models\Store;
use Illuminate\Foundation\Http\FormRequest;

class ListStoresRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => 'required|in:'.implode(',', Store::TYPE),
            'search' => 'nullable|string',
        ];
    }
}
