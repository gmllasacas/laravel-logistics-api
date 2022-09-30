<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageSampleSpecialInstruction extends Model
{
    public $timestamps = false;

    protected $table = 'package_sample_special_instuctions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_sample_id',
        'instruction',
    ];

    public function package_sample()
    {
        return $this->belongsTo(PackageSample::class, "package_sample_id");
    }
}
