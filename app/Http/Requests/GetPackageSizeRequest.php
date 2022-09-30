<?php

namespace App\Http\Requests;

use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;

class GetPackageSizeRequest extends FormRequest
{
    public function rules()
    {
        return [
            'weight' => 'required|numeric|regex:/^\d+\.\d{2}$/',
            'weight_uom' => 'required|string|in:'.implode(',', Package::WEIGHT),
            'dimensions' => 'required|array',
            'dimensions.length' => 'required|integer',
            'dimensions.width' => 'required|integer',
            'dimensions.height' => 'required|integer',
            'dimensions.uom' => 'required|string|in:'.implode(',', Package::DIMENSION),
        ];
    }
}
