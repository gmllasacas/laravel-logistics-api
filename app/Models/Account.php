<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Account extends Model
{
    protected $table = 'accounts';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'guid',
        'name',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'account_id');
    }

    public function speed_services()
    {
        return $this->belongsToMany(SpeedService::class, 'service_subscriptions', 'account_id', 'speed_service_id')
            ->withPivot('consolidated_cut_off');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'account_id');
    }

    public function notification_preferences()
    {
        return $this->hasOne(NotificationPreference::class, "account_id");
    }

    public function generateGuid()
    {
        $this->guid = Str::random('8').'-'.Str::random('4').'-'.Str::random('4').'-'.Str::random('4').'-'.Str::random('12');
    }
}
