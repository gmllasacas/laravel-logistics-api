<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPrice extends Model
{
    protected $table = 'delivery_prices';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'route_id',
        'delivery_id',
        'delivery_status_id',
        'esign_cost',
        'attempt_no',
        'attempt_cost',
        'total_cost',
        'json_data',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, "delivery_id");
    }

    public function delivery_status()
    {
        return $this->belongsTo(DeliveryStatus::class, "delivery_status_id");
    }
}
