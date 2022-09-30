<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageLabel extends Model
{
    public $timestamps = false;

    protected $table = 'package_labels';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'package_id',
        'label_url',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function package()
    {
        return $this->belongsTo(Package::class, "package_id");
    }
}
