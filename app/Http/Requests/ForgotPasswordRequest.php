<?php

namespace App\Http\Requests;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Package;
use App\Models\SpeedService;
use App\Rules\DeliveryWindowEnd;
use App\Rules\DeliveryWindowStart;
use App\Rules\OrderNumber;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email' => 'required|exists:users,email',
        ];
    }
}
