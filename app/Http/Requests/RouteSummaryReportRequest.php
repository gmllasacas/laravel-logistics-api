<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RouteSummaryReportRequest extends FormRequest
{
    public function rules()
    {
        return [
            'route_id' => 'required|string',
        ];
    }
}
