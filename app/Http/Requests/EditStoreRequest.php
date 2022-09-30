<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Store;
use App\Rules\StateForCountry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditStoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => 'required|in:'.implode(',', Store::TYPE),
            'store_id' => 'exclude',
            'name' => 'required|string',
            'cut_off' => 'nullable|date_format:H:i',
            'loading_time' => 'nullable|integer|min:1',
            'max_vehicles' => 'nullable|integer|min:1',
            'open_hours' => 'required|array',
            'open_hours.*.start_time' => 'required|date_format:H:i',
            'open_hours.*.end_time' => 'required|date_format:H:i|after:open_hours.*.start_time',
            'open_hours.*.pickup_start' => 'nullable|date_format:H:i',
            'open_hours.*.pickup_end' => 'nullable|date_format:H:i|after:open_hours.*.pickup_start',
            'open_hours.*.day_of_week' => 'required|date_format:D',
            'contact' => 'required|array',
            'contact.first_name' => 'required|string',
            'contact.last_name' => 'required|string',
            'contact.email' => 'required|email',
            'contact.phone_number' => 'required|string|regex:/^\+\d{11}$/',
            'contact.email_enabled' => 'required|boolean',
            'contact.sms_enabled' => 'required|boolean',
            'address' => 'required|array',
            'address.type' => 'required|in:'.implode(',', Address::TYPE),
            'address.line1' => 'required|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'address.line2' => 'nullable|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'address.unit_number' => 'nullable|string',
            'address.buzzer_code' => 'nullable|string',
            'address.location' => 'nullable|string',
            'address.landmark' => 'nullable|string',
            'address.city' => 'required|string|regex:/^[\sa-zA-Z]{1,}$/',
            'address.postal_zip_code' => 'required|string',
            'address.state_province' => ['required', 'string', 'exists:province_states,code', new StateForCountry()],
            'address.country' => 'required|string|exists:countries,code',
        ];
    }
}
