<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Package;
use App\Models\SpeedService;
use App\Rules\DeliveryWindowEnd;
use App\Rules\DeliveryWindowStart;
use App\Rules\OrderNumber;
use App\Rules\StateForCountry;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryRequest extends FormRequest
{
    public function rules()
    {
        return [
            'delivery_date' => ['required_if:speed_service,'.SpeedService::SPEED['SCHEDULED'], 'date', 'date_format:Y-m-d', 'after:'.date('Y-m-d', strtotime('+1 days'))],
            'delivery_windows' => 'nullable|array',
            'delivery_windows.*.start_datetime' => ['required_unless:speed_service,NEXT_DAY,SCHEDULED', 'date', 'date_format:Y-m-d\TH:i:s', 'after:now', new DeliveryWindowStart()],
            'delivery_windows.*.end_datetime' => ['required_unless:speed_service,NEXT_DAY,SCHEDULED', 'date', 'date_format:Y-m-d\TH:i:s', 'after:schedule.delivery_window_start_time', new DeliveryWindowEnd()],
            'pickup' => 'required|array',
            'pickup.store_id' => 'nullable|required_without:pickup.address|exists:stores,store_id',
            'pickup.address' => 'array',
            'pickup.address.name' => 'nullable|string',
            'pickup.address.address_line1' => 'required_without:pickup.store_id|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'pickup.address.address_line2' => 'nullable|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'pickup.address.location' => 'nullable|string',
            'pickup.address.landmark' => 'nullable|string',
            'pickup.address.city' => 'required_without:pickup.store_id|string|regex:/^[\sa-zA-Z]{1,}$/',
            'pickup.address.state_province' => ['required_without:pickup.store_id', 'string', 'exists:province_states,code'],
            'pickup.address.postal_zip_code' => 'required_without:pickup.store_id|string',
            'pickup.pick_up_phone_number' => 'nullable|string|regex:/^\+\d{11}$/',
            'dropoff' => 'nullable|array',
            'dropoff.store_id' => 'nullable|required_without:dropoff.address|exists:stores,store_id',
            'dropoff.address' => 'nullable|array',
            'dropoff.address.name' => 'nullable|string',
            'dropoff.address.address_line1' => 'required_without:dropoff.store_id|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'dropoff.address.address_line2' => 'nullable|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'dropoff.address.location' => 'nullable|string',
            'dropoff.address.landmark' => 'nullable|string',
            'dropoff.address.unit_number' => 'nullable|string',
            'dropoff.address.buzzer_code' => 'nullable|string',
            'dropoff.address.city' => 'required_without:dropoff.store_id|string|regex:/^[\sa-zA-Z]{1,}$/',
            'dropoff.address.state_province' => ['required_without:dropoff.store_id', 'string', 'exists:province_states,code'],
            'dropoff.address.postal_zip_code' => 'required_without:dropoff.store_id|string',
            'dropoff.consignee_phone_number' => 'nullable|string|regex:/^\+\d{11}$/',
            'dropoff.consignee_email' => 'nullable|string|email',
            'dropoff.consignee_first_name' => 'nullable|string|regex:/^[a-zA-Z\s]{1,}$/',
            'dropoff.consignee_last_name' => 'nullable|string|regex:/^[a-zA-Z\s]{1,}$/',
            //'packages' => 'required|array',
            //'packages.*.order_number' => ['nullable', 'string', new OrderNumber()],
            'special_instructions' => 'nullable|string',
            'ready_for_pickup' => 'required|boolean',
            'speed_service' => 'required|string|in:'.implode(',', SpeedService::SPEED),
            //Exclude other fields
            'pickup.address.type' => 'exclude',
            'pickup.address.country' => 'exclude',
            'pickup.contacts' => 'exclude',
            'dropoff.address.type' => 'exclude',
            'dropoff.address.country' => 'exclude',
            'dropoff.contacts' => 'exclude',
        ];
    }
}
