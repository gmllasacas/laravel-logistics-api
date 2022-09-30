<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageSpecialInstruction extends Model
{
    public $timestamps = false;

    protected $table = 'package_special_instuctions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_id',
        'instruction',
    ];

    /**
     * Instruction types
     */
    const INSTRUCTION = [
        'HAZARDOUS',
        'FRAGILE',
        'STACKABLE'
    ];

    public function package()
    {
        return $this->belongsTo(Package::class, "package_id");
    }
}
