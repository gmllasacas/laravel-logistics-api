<?php

namespace App\Rules;

use App\Models\SpeedService;
use App\Repositories\StoreRepository;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\DataAwareRule;

class OpenHours implements Rule, DataAwareRule
{
    /**
     * All of the data under validation.
     *
     * @var array
     */
    protected $data = [];

    /**
     * @var
     */
    protected $value;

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
        $this->value = $value;

        //solve EST and UTC time difference
        $today = new \DateTime();
        $today->setTimezone(new \DateTimeZone('America/New_York'));
        $today = $today->format('Y-m-d');


        if (in_array($value, [SpeedService::SPEED['NEXT_DAY'], SpeedService::SPEED['SAME_DAY'], SpeedService::SPEED['SCHEDULED']]) && data_get($this->data, 'pickup.store_id')) {
            //Default start 7AM EST
            if ($value == SpeedService::SPEED['NEXT_DAY']) {
                $origin_start = date("Y-m-d", strtotime("+1 day", strtotime($today)));
            } elseif ($value == SpeedService::SPEED['SCHEDULED']) {
                $origin_start = date("Y-m-d", strtotime(data_get($this->data, 'delivery_date')));
            } elseif ($value == SpeedService::SPEED['SAME_DAY']) {
                $origin_start = date('Y-m-d');
            }

            $open_hours = (new StoreRepository())
                ->getOpenHoursByStoreAndDay(data_get($this->data, 'pickup.store_id'), date('D', strtotime($origin_start)));
            if ($open_hours) {
                return true;
            } else {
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
        return SpeedService::userFriendlyMapping($this->value).' delivery is not available for the date selected.';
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
