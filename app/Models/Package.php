<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $timestamps = false;

    protected $table = 'packages';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'description',
        'name',
        'value',
        'value_currency',
        'weight',
        'weight_uom',
        'length',
        'height',
        'width',
        'dimension_uoms',
        'size',
        'order_number',
        'tracking_number',
        'group',
    ];

    protected $hidden = [
        'delivery_id'
    ];

    /**
     * Currencies list
     */
    const CURRENCY = [
        'USD' => 'USD',
        'CAD' => 'CAD'
    ];

    /**
     * Weight UOM
     */
    const WEIGHT = [
        'LBS' => 'LBS',
        'KG' => 'KG'
    ];

    /**
     * Dimension UOMS
     */
    const DIMENSION = [
        'IN' => 'IN',
        'CM' => 'CM'
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, "delivery_id");
    }

    public function statuses()
    {
        return $this->hasMany(PackageStatus::class, "package_id");
    }

    public function special_instructions()
    {
        return $this->hasMany(PackageSpecialInstruction::class, "package_id");
    }

    public function recent_status()
    {
        return $this->hasOne(PackageStatus::class, 'package_id')
            ->orderBy('package_statuses.delivery_status_received_at', 'DESC');
    }

    public function customer_charge()
    {
        return $this->hasOne(CustomerCharge::class, 'package_id');
    }

    /**
     * Generate tracking number for package
     */
    public function generateTrackingNumber(): void
    {
        if (!$this->tracking_number) {
            $service_map = [
                'EXPRESS' => 'EX',
                'SAME_DAY' => 'SD',
                'NEXT_DAY' => 'ND',
                'SCHEDULED' => 'SC',
            ];

            $epoch = substr(time(), 6);
            $tracking_num = $this->delivery->type . $service_map[$this->delivery->speed_service] . rand(100000, 999999) . $epoch . rand(10, 99);

            $check_sum = substr(hexdec(hash("crc32b", $tracking_num)), 0, 2);

            $this->tracking_number = $tracking_num . $check_sum;
        }
    }
}
