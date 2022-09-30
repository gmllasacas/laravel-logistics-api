<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSubscription extends Model
{
    public $timestamps = false;

    protected $table = 'service_subscriptions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'account_id',
        'speed_service_id',
        'consolidated_cut_off'
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, "account_id");
    }

    public function speed_service()
    {
        return $this->belongsTo(SpeedService::class, "speed_service_id");
    }
}
