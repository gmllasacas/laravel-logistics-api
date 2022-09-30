<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryWindow extends Model
{
    public $timestamps = false;

    protected $table = 'delivery_windows';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'start_datetime',
        'end_datetime',
    ];

    protected $dates = ['start_datetime', 'end_datetime'];

    protected $hidden = [
        'delivery_id'
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, "delivery_id");
    }
}
