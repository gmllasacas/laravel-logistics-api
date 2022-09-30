<?php

namespace App\Rules;

use App\Models\OpenHour;
use App\Models\SpeedService;
use App\Models\Store;
use App\Repositories\StoreRepository;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\DataAwareRule;

class DeliveryWindowStart implements Rule, DataAwareRule
{
    /**
     * All of the data under validation.
     *
     * @var array
     */
    protected $data = [];

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $offset = config('app.fareye_time_offset', 1);
        $operational_start = config('app.operational_start_time', 11);
        $operational_end = config('app.operational_end_time', 23);

        //solve EST and UTC time difference
        $today = new \DateTime();
        $today->setTimezone(new \DateTimeZone('America/New_York'));
        $today = $today->format('Y-m-d');

        if ($this->data['speed_service'] == SpeedService::SPEED['NEXT_DAY']) {
            //Default start 7AM EST
            $origin_start_time = date("Y-m-d {$operational_start}:00:00", strtotime("+1 day", strtotime($today)));
        } elseif ($this->data['speed_service'] == SpeedService::SPEED['SCHEDULED']) {
            //Default start 7am EST
            $delivery_date = data_get($this->data, 'delivery_date');
            $origin_start_time = date("Y-m-d {$operational_start}:00:00", strtotime($delivery_date));
        } else {
            $origin_start_time = date('Y-m-d H:i:s', strtotime("+5 mins"));
        }

        if ($this->data['speed_service'] == SpeedService::SPEED['SCHEDULED']) {
            if (strtotime($origin_start_time) >= strtotime($value)) {
                return false;
            }
        } else {
            if ($store_id = data_get($this->data, 'pickup.store_id')) {
                $open_hours = (new StoreRepository())
                    ->getOpenHoursByStoreAndDay($store_id, date('D', strtotime($origin_start_time)));

                if ($open_hours) {
                    $start_time = $open_hours->pickup_start ? $open_hours->pickup_start : $open_hours->start_time;
                    if ($this->data['speed_service'] == SpeedService::SPEED['NEXT_DAY']) {
                        $open_time = date('Y-m-d ' . $start_time, strtotime('+1 day', strtotime($today)));
                    } elseif ($this->data['speed_service'] == SpeedService::SPEED['SCHEDULED']) {
                        $delivery_date = data_get($this->data, 'delivery_date');
                        $open_time = date('Y-m-d ' . $start_time, strtotime($delivery_date));
                    } else {
                        $open_time = date('Y-m-d ' . $start_time);
                    }

                    $origin_start_time = $open_time > $origin_start_time
                        ? $open_time : $origin_start_time;
                }
            }

            $origin_end_time = date('Y-m-d H:i:s', strtotime("+{$offset} hours", strtotime($origin_start_time)));

            if (strtotime($origin_end_time) >= strtotime($value)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return ':attribute is not valid';
    }

    /**
     * Set the data under validation.
     *
     * @param  array  $data
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }
}
