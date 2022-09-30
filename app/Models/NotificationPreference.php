<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $table = 'notification_preferences';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'account_id',
        'customer_email',
        'customer_sms',
        'customer_voice',
        'customer_account',
        'customer_marketing',
        'consignee_email',
        'consignee_sms',
        'consignee_voice'
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'id',
        'account_id',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, "account_id");
    }
}
