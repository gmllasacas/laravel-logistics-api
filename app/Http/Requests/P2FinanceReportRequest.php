<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class P2FinanceReportRequest extends FormRequest
{
    public function rules()
    {
        return [
            'date_start' => 'required|date|date_format:Y-m-d',
            'date_end' => 'required|date|date_format:Y-m-d|after:date_start',
        ];
    }
}
