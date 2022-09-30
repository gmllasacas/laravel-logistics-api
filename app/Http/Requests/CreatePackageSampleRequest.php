<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Package;
use App\Models\PackageSpecialInstruction;
use App\Models\SpeedService;
use App\Rules\DeliveryWindowEnd;
use App\Rules\DeliveryWindowStart;
use App\Rules\OrderNumber;
use App\Rules\StateForCountry;
use Illuminate\Foundation\Http\FormRequest;

class CreatePackageSampleRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'value' => 'nullable|numeric|regex:/^\d+\.\d{2}$/',
            'value_currency' => 'required|string|in:'.implode(',', Package::CURRENCY),
            'weight' => 'numeric|regex:/^\d+\.\d{2}$/|min:0.01',
            'weight_uom' => 'required|string|in:'.implode(',', Package::WEIGHT),
            'length' => 'required|integer|min:1',
            'width' => 'required|integer|min:1',
            'height' => 'required|integer|min:1',
            'dimension_uoms' => 'required|string|in:'.implode(',', Package::DIMENSION),
            'special_instructions' => 'nullable|array',
            'special_instructions.*' => 'nullable|string|in:'.implode(',', PackageSpecialInstruction::INSTRUCTION),
        ];
    }
}
