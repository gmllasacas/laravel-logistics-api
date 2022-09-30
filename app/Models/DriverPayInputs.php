<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPayInputs extends Model
{
    protected $table = 'driver_pay_inputs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'driver_id',
        'driver_name',
        'route_id',
        'market',
        'vehicle_type',
        'area_type',
        'distance',
        'travel_time',
        'wait_time',
        'status',
        'route_json',
    ];
}
