<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageStatus extends Model
{
    public $timestamps = false;

    protected $table = 'package_statuses';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_id',
        'delivery_status',
        'delivery_status_codes',
        'delivery_status_description',
        'delivery_status_received_at',
        'last_updated_at',
        'comments',
        'expected_delivery_date',
        'estimated_delivery_date',
        'received_by',
        'relation',
        'epod',
        'signature',
        'customer_name',
    ];

    /**
     * Hidden field from toArray()
     *
     * @var array
     */
    protected $hidden = [
        'id',
    ];

    protected $dates = ['delivery_status_received_at', 'last_updated_at', 'expected_delivery_date', 'estimated_delivery_date'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function package()
    {
        return $this->belongsTo(Package::class, "package_id");
    }

    /**
     * Package statuses enum
     */
    const WEBHOOK_STATUSES = [
        'ITEM_MISSING' => 'ITEM_MISSING',
        'ITEM_PICKED' => 'ITEM_PICKED',
        'DAMAGED' => 'DAMAGED',
        'ITEM_PICKUP_FAIL' => 'ITEM_PICKUP_FAIL',
        'OUT_FOR_DELIVERY' => 'OUT_FOR_DELIVERY',
        'REACHED_DEST_HUB' => 'REACHED_DEST_HUB',
        'DELIVERED' => 'DELIVERED',
        'ITEM_MISSING_2' => 'ITEM_MISSING_2',
        'UNDELIVERED' => 'UNDELIVERED',
        'RTO_COMPLETED' => 'RTO_COMPLETED',
        'RETURN_FAILED' => 'RETURN_FAILED',
        'RETURN_SUCCESS' => 'RETURN_SUCCESS',
    ];

    /**
     * Package statuses which require epod to be presented
     */
    const STATUSES_WITH_EPOD = [
        'DAMAGED',
        'ITEM_PICKUP_FAIL',
        'DELIVERED',
        'UNDELIVERED'
    ];
}
