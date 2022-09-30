<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'addresses';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'name',
        'line1',
        'line2',
        'unit_number',
        'buzzer_code',
        'location',
        'landmark',
        'city',
        'postal_code',
        'province_state_id',
        'country_id',
        'store_id',
    ];

    protected $hidden = [
        'province_state_id',
        'country_id',
        'store_id',
    ];

    const TYPE = [
        'BUSINESS' => 'BUSINESS',
        'RESIDENTIAL' => 'RESIDENTIAL',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, "store_id");
    }

    public function province_state()
    {
        return $this->belongsTo(ProvinceState::class, "province_state_id");
    }

    public function country()
    {
        return $this->belongsTo(Country::class, "country_id");
    }

    public function pickups()
    {
        return $this->hasMany(Delivery::class, "pickup_address_id");
    }

    public function dropoffs()
    {
        return $this->hasMany(Delivery::class, "dropoff_address_id");
    }
}
