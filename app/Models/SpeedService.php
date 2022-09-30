<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpeedService extends Model
{
    public $timestamps = false;

    protected $table = 'speed_services';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_speed',
        'hours',
        'p2p_cut_off'
    ];

    const SPEED = [
        'EXPRESS' => 'EXPRESS',
        'SAME_DAY' => 'SAME_DAY',
        'NEXT_DAY' => 'NEXT_DAY',
        'TWO_DAYS' => 'TWO_DAYS',
        'SCHEDULED' =>'SCHEDULED'
    ];

    public function accounts()
    {
        return $this->belongsToMany(Account::class, 'service_subscriptions', 'speed_service_id', 'account_id');
    }

    /**
     * Map speed services to FarEye
     *
     * @param string $speed
     * @return string
     */
    public static function farEyeMapping(string $speed): string
    {
        $arr = [
            'EXPRESS' => 'Express',
            'SAME_DAY' => 'SameDay',
            'NEXT_DAY' => 'NextDay',
            'SCHEDULED' => 'Scheduled',
        ];

        return $arr[$speed];
    }

    /**
     * Map speed services to user friendly names
     *
     * @param string $speed
     * @return string
     */
    public static function userFriendlyMapping(string $speed): string
    {
        $arr = [
            'EXPRESS' => 'Express',
            'SAME_DAY' => 'Same Day',
            'NEXT_DAY' => 'Next Day',
            'SCHEDULED' => 'Scheduled',
        ];

        return $arr[$speed];
    }
}
