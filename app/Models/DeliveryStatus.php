<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryStatus extends Model
{
    protected $table = 'delivery_statuses';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'status',
        'status_code',
        'status_received_at',
        'last_updated_at'
    ];

    /**
     * Hidden field from toArray()
     *
     * @var array
     */
    protected $hidden = [
        'id',
        'delivery_id'
    ];

    protected $dates = ['status_received_at', 'last_updated_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function delivery()
    {
        return $this->belongsTo(Delivery::class, "delivery_id");
    }

    /**
     * Delivery statuses enum
     */
    const WEBHOOK_STATUSES = [
        'CANCELLED' => 'CANCELLED',
        'ORDER_CONFIRMED' => 'ORDER_CONFIRMED',
        'ORDER_SCHEDULED' => 'ORDER_SCHEDULED',
        'ORDER_UPDATED' => 'ORDER_UPDATED',
        'ORDER_LOCKED' => 'ORDER_LOCKED',
        'ORDER_ROUTED' => 'ORDER_ROUTED',
        'ORDER_ASSIGNED_TO_DRIVER' => 'ORDER_ASSIGNED_TO_DRIVER',
        'OUT_FOR_PICKUP' => 'OUT_FOR_PICKUP',
        'ARRIVED_AT_PICKUP' => 'ARRIVED_AT_PICKUP',
        'START_LOADING' => 'START_LOADING',
        'PICKUP_SUCCESS' => 'PICKUP_SUCCESS',
        'PARTIAL_PICKUP' => 'PARTIAL_PICKUP',
        'OUT_FOR_DELIVERY' => 'OUT_FOR_DELIVERY',
        'DELIVERY_SUCCESS' => 'DELIVERY_SUCCESS',
        'PARTIAL_DELIVERY' => 'PARTIAL_DELIVERY',
        'PICKUP_FAILED' => 'PICKUP_FAILED',
        'UNDELIVERED' => 'UNDELIVERED',
        'RETURN_SUCCESS' => 'RETURN_SUCCESS',
        'READY_TO_SHIP' => 'READY_TO_SHIP',
    ];
}
