<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProvinceState extends Model
{
    public $timestamps = false;

    protected $table = 'province_states';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code',
        'name',
        'country_id'
    ];

    protected $hidden = [
        'id',
        'country_id'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, "country_id");
    }
}
