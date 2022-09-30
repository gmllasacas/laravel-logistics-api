<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPay extends Model
{
    protected $table = 'driver_pays';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'driver_pay_input_id',
        'vehicle_running_cost',
        'driver_time_based_cost',
        'vehicle_cost',
        'total_cost',
        'status_id',
        'json_data',
    ];

    public function driver_pay_input()
    {
        return $this->belongsTo(DriverPayInputs::class, 'driver_pay_input_id');
    }
}
