<?php

namespace App\Repositories;

use App\Models\Address;
use App\Models\Country;
use App\Models\ProvinceState;

class AddressRepository
{
    /**
     * Create new address
     *
     * @param array $data
     * @return Address
     */
    public static function create(array $data): Address
    {
        $country = Country::query()
            ->where('code', $data['country'])
            ->first();

        $state = ProvinceState::query()
            ->where('code', $data['state_province'])
            ->where('country_id', $country->id)
            ->first();

        $data['line1'] = data_get($data, 'address_line1');
        $data['line2'] = data_get($data, 'address_line2');
        $data['postal_code'] = $data['postal_zip_code'];
        $data['province_state_id'] = $state->id;
        $data['country_id'] = $state->country_id;
        $address = Address::create($data);

        return $address;
    }

    /**
     * @param Address $address
     * @param array $data
     * @return Address
     */
    public static function update(Address $address, array $data): Address
    {
        $country = Country::query()
            ->where('code', $data['country'])
            ->first();

        $state = ProvinceState::query()
            ->where('code', $data['state_province'])
            ->where('country_id', $country->id)
            ->first();

        $data['line1'] = data_get($data, 'address_line1');
        $data['line2'] = data_get($data, 'address_line2');
        $data['postal_code'] = $data['postal_zip_code'];
        $data['province_state_id'] = $state->id;
        $data['country_id'] = $state->country_id;
        $address->fill($data);
        $address->save();

        return $address;
    }

    /**
     * Get the list of country states/provinces
     *
     * @param string $country_code
     * @param string|null $search
     */
    public static function getStateProvinces(string $country_code, string $search = null)
    {
        $q = ProvinceState::query()
            ->select('province_states.*')
            ->leftJoin('countries as c', 'c.id', '=', 'province_states.country_id')
            ->where('c.code', $country_code);

        if ($search) {
            $q->where('province_states.name', 'LIKE', "%{$search}%");
        }

        return $q->get();
    }
}

