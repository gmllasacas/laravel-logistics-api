<?php

namespace App\Models;

use App\Exceptions\CreateException;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $table = 'deliveries';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_id',
        'account_id',
        'pickup_address_id',
        'dropoff_address_id',
        'distance',
        'type',
        'pick_up_phone_number',
        'consignee_phone_number',
        'consignee_email',
        'consignee_first_name',
        'consignee_last_name',
        'speed_service',
        'delivery_date',
        'special_instructions',
        'last_status',
        'ready_for_pickup',
        'esignature',
    ];

    /**
     * The attributes that are visible
     *
     * @var array
     */
    protected $visible = [
        'delivery_id',
        'type',
        'distance',
        'pick_up_phone_number',
        'consignee_phone_number',
        'consignee_email',
        'consignee_first_name',
        'consignee_last_name',
        'speed_service',
        'delivery_date',
        'special_instructions',
        'ready_for_pickup',
        'created_at'
    ];

    /**
     * Type of the delivery
     */
    const TYPE = [
        'PP',
        'LM',
        'CD',
        'FX',
        'CC',
    ];

    protected $dates = ['delivery_date'];

    public function account()
    {
        return $this->belongsTo(Account::class, "account_id");
    }

    public function packages()
    {
        return $this->hasMany(Package::class, "delivery_id");
    }

    public function pickup_address()
    {
        return $this->belongsTo(Address::class, "pickup_address_id");
    }

    public function dropoff_address()
    {
        return $this->belongsTo(Address::class, "dropoff_address_id");
    }

    public function pickup_contact()
    {
        return $this->hasMany(Contact::class, "delivery_id")
            ->where('contacts.delivery_contact_type', 'pickup');
    }

    public function dropoff_contact()
    {
        return $this->hasMany(Contact::class, "delivery_id")
            ->where('contacts.delivery_contact_type', 'dropoff');
    }

    public function delivery_windows()
    {
        return $this->hasMany(DeliveryWindow::class, "delivery_id");
    }

    public function pods()
    {
        return $this->hasMany(ProofOfDelivery::class, "delivery_id");
    }

    public function recent_status()
    {
        $q = DeliveryStatus::query()
            ->where('delivery_id', $this->id)
            ->orderBy('status_received_at', 'DESC')
            ->first();

        return $q;
    }

    /**
     * Generate Delivery ID for new records
     */
    public function generateDeliveryId(int $try = 0): void
    {
        $id = rand(109999, 990000) - rand(1000, 9999) + rand(1000, 9999);
        $check_sum = substr(hexdec(hash("crc32b", $id)), 0, 2);
        $id .= $check_sum;

        //check if we already have this delivery_id in DB, if yes rerun this function recursively
        $delivery = self::query()->where('delivery_id', $id)->first();
        if ($delivery) {
            if ($try == 3) {
                throw new CreateException('Unable to create unique delivery_id');
            }

            $try++;
            $this->generateDeliveryId($try);
        }

        $this->delivery_id = $id;
    }

    /**
     * Checks if delivery editable
     *
     * @return bool
     */
    public function isEditable(): bool
    {
        $status = $this->recent_status();
        if (
            $status &&
            in_array($status->status_code, [
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_CONFIRMED'],
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_SCHEDULED'],
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_UPDATED']
            ])
        ) {
            return true;
        }

        return false;
    }
}
