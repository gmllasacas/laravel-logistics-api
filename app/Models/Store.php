<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $table = 'stores';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'name',
        'store_id',
        'cut_off',
        'loading_time',
        'max_vehicles',
        'customer_id',
        'address_id',
    ];

    /**
     * @var array
     */
    protected $hidden = [
        'id',
        'customer_id',
        'address_id',
    ];

    /**
     * Store Types
     */
    const TYPE = [
        'pickup' => 'pickup',
        'dropoff' => 'dropoff'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, "customer_id");
    }

    public function open_hours()
    {
        return $this->hasMany(OpenHour::class, "store_id");
    }

    public function address()
    {
        return $this->belongsTo(Address::class, "address_id");
    }

    public function contact()
    {
        return $this->hasOne(StoreContact::class, "store_id");
    }

    public function generateStoreId()
    {
        $store_id = $this->customer->code;
        $store_id .= rand(100, 999);

        $this->store_id = $store_id;
    }
}
