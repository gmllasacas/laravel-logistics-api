<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageSample extends Model
{
    public $timestamps = false;

    protected $table = 'package_samples';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_id',
        'name',
        'description',
        'value',
        'value_currency',
        'weight',
        'weight_uom',
        'length',
        'height',
        'width',
        'dimension_uoms',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, "customer_id");
    }

    public function special_instructions()
    {
        return $this->hasMany(PackageSampleSpecialInstruction::class, "package_sample_id");
    }
}
