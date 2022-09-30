<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCharge extends Model
{
    protected $table = 'customer_charges';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_id',
        'base_cost',
        'order_base_cost',
        'margin',
        'base_volume_discount',
        'fuel_sub_charge',
        'carbon_sub_charge',
        'total_base_price',
        'delivery_option_price',
        'charge_status',
        'json_data'
    ];

    const CHARGE_STATUS = [
        'Estimated' => 'Estimated',
        'Completed' => 'Completed',
        'RoutePlanned' => 'RoutePlanned',
        'RouteAssigned' => 'RouteAssigned',
        'RouteCanceled' => 'RouteCanceled',
        'RouteCompleted' => 'RouteCompleted'
    ];

    public function package()
    {
        return $this->belongsTo(Package::class, "package_id");
    }
}
