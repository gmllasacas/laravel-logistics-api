<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FSADriverPay extends Model
{
    protected $table = 'fsa_driver_pays';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'driver_pay_input_id',
        'delivery_id',
        'fsa',
        'fsaprice',
        'no_of_packages',
        'total_pay',
        'status',
        'attempted',
    ];

    public function driver_pay_input()
    {
        return $this->belongsTo(DriverPayInputs::class, 'driver_pay_input_id');
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }
}
