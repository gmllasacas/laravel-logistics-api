<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenHour extends Model
{
    protected $table = 'open_hours';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'store_id',
        'start_time',
        'end_time',
        'pickup_start',
        'pickup_end',
        'day_of_week',
    ];

    protected $hidden = [
        'store_id',
        'created_at',
        'updated_at'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, "store_id");
    }
}
