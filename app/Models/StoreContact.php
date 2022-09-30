<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreContact extends Model
{
    public $timestamps = false;

    protected $table = 'store_contacts';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'store_id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'email_enabled',
        'sms_enabled'
    ];

    protected $hidden = [
        'store_id'
    ];
}
