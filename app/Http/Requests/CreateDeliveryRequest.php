<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Package;
use App\Models\SpeedService;
use App\Rules\DeliveryWindowEnd;
use App\Rules\DeliveryWindowStart;
use App\Rules\OpenHours;
use App\Rules\OrderNumber;
use App\Rules\StateForCountry;
use App\Rules\TrackingNumberOnMultiplePackages;
use Illuminate\Foundation\Http\FormRequest;

class CreateDeliveryRequest extends FormRequest
{
    public function rules()
    {
        return [
            'delivery_date' => ['required_if:speed_service,'.SpeedService::SPEED['SCHEDULED'], 'date', 'date_format:Y-m-d', 'after:'.date('Y-m-d', strtotime('+1 days'))],
            'delivery_windows' => 'nullable|array',
            'delivery_windows.*.start_datetime' => ['required_with:delivery_windows', 'date', 'date_format:Y-m-d\TH:i:s', 'after:now', new DeliveryWindowStart()],
            'delivery_windows.*.end_datetime' => ['required_with:delivery_windows', 'date', 'date_format:Y-m-d\TH:i:s', 'after:schedule.delivery_window_start_time', new DeliveryWindowEnd()],
            'speed_service' => ['required', 'string', 'in:'.implode(',', SpeedService::SPEED), new OpenHours()],
            'pickup' => 'required|array',
            'pickup.store_id' => 'nullable|required_without:pickup.address|exists:stores,store_id',
            'pickup.address' => 'nullable|array|required_without:pickup.store_id',
            'pickup.address.type' => 'nullable|string|in:'.implode(',', Address::TYPE),
            'pickup.address.name' => 'required_without:pickup.store_id|string',
            'pickup.address.address_line1' => 'required_without:pickup.store_id|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'pickup.address.address_line2' => 'nullable|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'pickup.address.location' => 'nullable|string',
            'pickup.address.landmark' => 'nullable|string',
            'pickup.address.city' => 'required_without:pickup.store_id|string|regex:/^[\sa-zA-Z]{1,}$/',
            'pickup.address.state_province' => ['required_without:pickup.store_id', 'string', 'exists:province_states,code', new StateForCountry()],
            'pickup.address.country' => 'required_without:pickup.store_id|string|exists:countries,code',
            'pickup.address.postal_zip_code' => 'required_without:pickup.store_id|string',
            'pickup.pick_up_phone_number' => 'required|string|regex:/^\+\d{11}$/',
            'pickup.contacts' => 'required|array',
            'pickup.contacts.*.type' => 'nullable|string|in:'.implode(',', Contact::TYPE),
            'pickup.contacts.*.first_name' => 'required|string|regex:/^[a-zA-Z\s]{1,}$/',
            'pickup.contacts.*.last_name' => 'nullable|string|regex:/^[a-zA-Z\s]{1,}$/',
            'pickup.contacts.*.notification_type' => 'nullable|string|in:'.implode(',', Contact::NOTIFICATION_TYPE),
            'pickup.contacts.*.phone_number' => 'nullable|string|regex:/^\+\d{11}$/',
            'pickup.contacts.*.email' => 'nullable|string|email',
            'dropoff' => 'required|array',
            'dropoff.store_id' => 'nullable|required_without:dropoff.address|exists:stores,store_id',
            'dropoff.address' => 'required_without:dropoff.store_id|array',
            'dropoff.address.type' => 'nullable|string|in:'.implode(',', Address::TYPE),
            'dropoff.address.name' => 'required_without:dropoff.store_id|string',
            'dropoff.address.address_line1' => 'required_without:dropoff.store_id|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'dropoff.address.address_line2' => 'nullable|string|regex:/^[\s\da-zA-Z\.\,\-\&]{1,}$/',
            'dropoff.address.unit_number' => 'nullable|string',
            'dropoff.address.buzzer_code' => 'nullable|string',
            'dropoff.address.location' => 'nullable|string',
            'dropoff.address.landmark' => 'nullable|string',
            'dropoff.address.city' => 'required_without:dropoff.store_id|string|regex:/^[\sa-zA-Z]{1,}$/',
            'dropoff.address.state_province' => ['required_without:dropoff.store_id', 'string', 'exists:province_states,code', new StateForCountry()],
            'dropoff.address.country' => 'required_without:dropoff.store_id|string|exists:countries,code',
            'dropoff.address.postal_zip_code' => 'required_without:dropoff.store_id|string',
            'dropoff.consignee_phone_number' => 'required|string|regex:/^\+\d{11}$/',
            'dropoff.consignee_email' => 'nullable|string|email',
            'dropoff.consignee_first_name' => 'required|string|regex:/^[a-zA-Z\s]{1,}$/',
            'dropoff.consignee_last_name' => 'nullable|string|regex:/^[a-zA-Z\s]{1,}$/',
            'dropoff.contacts' => 'required|array',
            'dropoff.contacts.*.type' => 'nullable|string|in:'.implode(',', Contact::TYPE),
            'dropoff.contacts.*.first_name' => 'required|string|regex:/^[a-zA-Z\s]{1,}$/',
            'dropoff.contacts.*.last_name' => 'nullable|string|regex:/^[a-zA-Z\s]{1,}$/',
            'dropoff.contacts.*.notification_type' => 'nullable|string|in:'.implode(',', Contact::NOTIFICATION_TYPE),
            'dropoff.contacts.*.phone_number' => 'required|string|regex:/^\+\d{11}$/',
            'dropoff.contacts.*.email' => 'nullable|string|email',
            'packages' => 'required|array',
            'packages.*.order_number' => ['nullable', 'string', new OrderNumber()],
            'packages.*.name' => 'required|string',
            'packages.*.description' => 'nullable|string',
            'packages.*.tracking_number' => ['nullable', 'string', 'unique:packages,tracking_number', 'distinct', new TrackingNumberOnMultiplePackages()],
            'packages.*.quantity' => 'required|integer|min:1',
            'packages.*.value' => 'required|numeric|regex:/^\d+\.\d{2}$/',
            'packages.*.value_currency' => 'required|string|in:'.implode(',', Package::CURRENCY),
            'packages.*.weight' => 'required|numeric|regex:/^\d+\.\d{2}$/|min:0.01',
            'packages.*.weight_uom' => 'required|string|in:'.implode(',', Package::WEIGHT),
            'packages.*.dimensions' => 'required|array',
            'packages.*.dimensions.length' => 'required|integer|min:1',
            'packages.*.dimensions.width' => 'required|integer|min:1',
            'packages.*.dimensions.height' => 'required|integer|min:1',
            'packages.*.dimensions.uom' => 'required|string|in:'.implode(',', Package::DIMENSION),
            'packages.*.special_instructions' => 'nullable|array',
            'packages.*.special_instructions.fragile' => 'nullable|boolean',
            'packages.*.special_instructions.hazardous' => 'nullable|boolean',
            'packages.*.special_instructions.stackable' => 'nullable|boolean',
            'packages.*.esign' => 'nullable|boolean',
            'special_instructions' => 'nullable|string',
            'ready_for_pickup' => 'required|boolean',
            'reattempt' => 'boolean|required_if:speed_service,'.SpeedService::SPEED['SAME_DAY'].','.SpeedService::SPEED['NEXT_DAY'],
            'esignature' => 'required|boolean',
        ];
    }
}
