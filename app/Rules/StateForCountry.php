<?php

namespace App\Rules;

use App\Models\Country;
use App\Models\Package;
use App\Models\ProvinceState;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\DataAwareRule;

class StateForCountry implements Rule, DataAwareRule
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
        $country_attr = str_replace('state_province', 'country', $attribute);

        if ($code = data_get($this->data, $country_attr)) {
            $country = Country::query()
                ->where('code', $code)
                ->first();

            if ($country) {
                $state = ProvinceState::query()
                    ->where('code', $value)
                    ->first();

                if ($state && $country->id != $state->country_id) {
                    return false;
                }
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
        return ":attribute doesn't belong to selected country.";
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
