<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Contact;
use App\Models\DeliveryStatus;
use App\Models\Package;
use App\Models\SpeedService;
use App\Rules\DeliveryWindowEnd;
use App\Rules\DeliveryWindowStart;
use App\Rules\OrderNumber;
use Illuminate\Foundation\Http\FormRequest;

class ListDeliveriesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'search' => 'nullable|string',
            'status' => 'nullable|in:'.implode(',', DeliveryStatus::WEBHOOK_STATUSES),
            'ready_for_pickup' => 'nullable|boolean',
            'created_at_from' => 'nullable|date|date_format:Y-m-d|required_with:created_at_to',
            'created_at_to' => 'nullable|date|date_format:Y-m-d|required_with:created_at_from|after_or_equal:created_at_from',
            'delivery_date_from' => 'nullable|date|date_format:Y-m-d|required_with:delivery_date_to',
            'delivery_date_to' => 'nullable|date|date_format:Y-m-d|required_with:delivery_date_from|after_or_equal:delivery_date_from',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1',
            'sort_by' => 'nullable|in:id,delivery_date,created_at',
            'sort_order' => 'required_with:sort_by|in:asc,desc',
        ];
    }
}
