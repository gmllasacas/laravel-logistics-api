<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnterpriseSettings extends Model
{
    protected $table = 'enterprise_settings';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_id',
        'no_of_reattempts',
        'same_day_reattempts',
        'next_day_reattempts',
        'reattempts_interval',
        'esign',
        'auto_ready_for_pickup',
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
