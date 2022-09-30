<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public $timestamps = false;

    protected $table = 'contacts';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'type',
        'delivery_contact_type',
        'name',
        'email',
        'phone_number',
        'notification_type'
    ];

    protected $hidden = [
        'delivery_id'
    ];

    /**
     * Type of the contact
     */
    const TYPE = [
        'BUSINESS',
        'PERSON'
    ];

    /**
     * Type of the delivery contact
     */
    const DELIVERY_CONTACT_TYPE = [
        'pickup',
        'dropoff'
    ];

    /**
     * Notification type
     */
    const NOTIFICATION_TYPE = [
        'NONE',
        'SMS',
        'EMAIL'
    ];
}
