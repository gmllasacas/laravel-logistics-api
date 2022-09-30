<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryGeolocation extends Model
{
    protected $table = 'delivery_geolocations';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'pickup_address',
        'pickup_lat',
        'pickup_long',
        'delivery_address',
        'delivery_lat',
        'delivery_long',
        'error_code',
        'error_message',
        'json_data',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, "delivery_id");
    }
}
