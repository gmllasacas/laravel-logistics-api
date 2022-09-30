<?php

namespace App\Rules;

use App\Models\OpenHour;
use App\Models\SpeedService;
use App\Models\Store;
use App\Repositories\StoreRepository;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\DataAwareRule;

class DeliveryWindowEnd implements Rule, DataAwareRule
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

        if ($this->data['speed_service'] == SpeedService::SPEED['SCHEDULED']) {
            //Default end 7PM EST
            $delivery_date = data_get($this->data, 'delivery_date');
            $origin_end_time = date("Y-m-d {$operational_end}:00:00", strtotime($delivery_date));

            if (strtotime($value) > strtotime($origin_end_time)) {
                return false;
            }
        } else {
            if ($this->data['speed_service'] == SpeedService::SPEED['NEXT_DAY']) {
                //Default start 7AM EST
                $origin_start_time = date("Y-m-d {$operational_start}:00:00", strtotime("+1 day", strtotime($today)));
            } else {
                $origin_start_time = date('Y-m-d H:i:s', strtotime("+5 mins"));
            }

            if ($store_id = data_get($this->data, 'pickup.store_id')) {
                $open_hours = (new StoreRepository())
                    ->getOpenHoursByStoreAndDay($store_id, date('D', strtotime($origin_start_time)));

                if ($open_hours) {
                    $start_time = $open_hours->pickup_start ? $open_hours->pickup_start : $open_hours->start_time;
                    if ($this->data['speed_service'] == SpeedService::SPEED['NEXT_DAY']) {
                        $open_time = date('Y-m-d ' . $start_time, strtotime('+1 day', strtotime($today)));
                    } else {
                        $open_time = date('Y-m-d ' . $start_time);
                    }

                    $origin_start_time = $open_time > $origin_start_time
                        ? $open_time : $origin_start_time;
                }
            }

            $origin_end_time = date('Y-m-d H:i:s', strtotime("+{$offset} hours", strtotime($origin_start_time)));

            $origin_end_tstmp = strtotime($origin_end_time);
            $start_attr = str_replace('end_datetime', 'start_datetime', $attribute);
            $delivery_start_tstmp = strtotime(data_get($this->data, $start_attr));
            $value_tstmp = strtotime($value);

            if ($this->data['speed_service'] == SpeedService::SPEED['NEXT_DAY']) {
                $end_time = date("Y-m-d {$operational_end}:00:00", strtotime('+1 day', strtotime($today)));

                if ($value_tstmp > strtotime($end_time)) {
                    return false;
                }
            } else {
                $service = SpeedService::query()->where('delivery_speed', $this->data['speed_service'])->first();

                //if delivery end not in range of SLA
                if ($hours = data_get($service, 'hours')) {
                    if ($value_tstmp > ($origin_end_tstmp + $hours*3600)) {
                        return false;
                    }
                }
            }

            //if difference less that driver delivery time
            if ($value_tstmp - $delivery_start_tstmp < $offset * 3600) {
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
