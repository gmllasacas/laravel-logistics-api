<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTypeSettings extends Model
{
    protected $table = 'order_type_settings';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_id',
        'type',
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'id',
        'customer_id',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, "customer_id");
    }
}
