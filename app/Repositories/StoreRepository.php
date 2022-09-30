<?php

namespace App\Repositories;

use App\Exceptions\CreateException;
use App\Models\Address;
use App\Models\Country;
use App\Models\OpenHour;
use App\Models\ProvinceState;
use App\Models\Store;
use App\Models\StoreContact;
use DB;

class StoreRepository
{
    /**
     * Getting list of stores for customer
     *
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function list(array $inputs)
    {
        $query = Store::query();

        if ($customer_id = data_get($inputs, 'customer_id')) {
            $query->where('customer_id', $customer_id);
        }

        if ($type = data_get($inputs, 'type')) {
            $query->where('type', $type);
        }

        if ($search = data_get($inputs, 'search')) {
            $query->where('stores.name', 'LIKE', '%'.$search.'%');
        }

        $query->orderBy('name', 'ASC');

        return $query->get();
    }

    /**
     * @param string $store_id
     * @param string $day
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public function getOpenHoursByStoreAndDay(string $store_id, string $day)
    {
        $item = OpenHour::query()
            ->select('open_hours.*')
            ->leftJoin('stores as s', 's.id', '=', 'open_hours.store_id')
            ->where('day_of_week', $day)
            ->where('s.store_id', $store_id)
            ->first();

        return $item;
    }

    /**
     * @param array $inputs
     * @return Store
     * @throws CreateException
     */
    public function add(array $inputs)
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $store = new Store();
            $store->type = data_get($inputs, 'type');
            $store->name = data_get($inputs, 'name');
            $store->cut_off = data_get($inputs, 'cut_off');
            $store->loading_time = data_get($inputs, 'loading_time');
            $store->max_vehicles = data_get($inputs, 'max_vehicles');
            $store->customer_id = data_get($inputs, 'customer_id');
            if (data_get($inputs, 'store_id')) {
                $store->store_id = data_get($inputs, 'store_id');
            } else {
                $store->generateStoreId();
            }

            $country = Country::query()
                ->where('code', data_get($inputs, 'address.country'))
                ->first();

            $state = ProvinceState::query()
                ->where('code', data_get($inputs, 'address.state_province'))
                ->where('country_id', $country->id)
                ->first();

            $address = new Address();
            $address->fill(data_get($inputs, 'address'));
            $address->postal_code = data_get($inputs, 'address.postal_zip_code');
            $address->name = data_get($inputs, 'name');
            $address->country_id = $country->id;
            $address->province_state_id = $state->id;
            $address->save();

            //setting current address record
            $store->address_id = $address->id;
            $store->save();

            $address->store_id = $store->id;
            $address->save();

            foreach ($inputs['open_hours'] as $open_hour) {
                $open_hour_item = new OpenHour();
                $open_hour_item->fill($open_hour);
                $open_hour_item->store_id = $store->id;
                $open_hour_item->save();
            }

            $contact = new StoreContact();
            $contact->fill(data_get($inputs, 'contact'));
            $contact->store_id = $store->id;
            $contact->save();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        $store->refresh();

        return $store;
    }

    /**
     * @param Store $store
     * @param array $inputs
     * @return Store
     * @throws CreateException
     */
    public function edit(Store $store, array $inputs)
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $store->type = data_get($inputs, 'type');
            $store->name = data_get($inputs, 'name');
            $store->cut_off = data_get($inputs, 'cut_off');
            $store->loading_time = data_get($inputs, 'loading_time');
            $store->max_vehicles = data_get($inputs, 'max_vehicles');
            $store->save();

            $country = Country::query()
                ->where('code', data_get($inputs, 'address.country'))
                ->first();

            $state = ProvinceState::query()
                ->where('code', data_get($inputs, 'address.state_province'))
                ->where('country_id', $country->id)
                ->first();

            $address = new Address();
            $address->fill(data_get($inputs, 'address'));
            $address->postal_code = data_get($inputs, 'address.postal_zip_code');
            $address->name = data_get($inputs, 'name');
            $address->country_id = $country->id;
            $address->province_state_id = $state->id;
            $address->store_id = $store->id;
            $address->save();

            $old_address = $store->address;

            $store->address_id = $address->id;
            $store->save();

            //Remove redundant address if no assignee
            if (!(count($old_address->pickups) || count($old_address->dropoffs))) {
                $old_address->delete();
            }

            foreach ($inputs['open_hours'] as $open_hour) {
                $open_hour_item = OpenHour::firstOrNew(['store_id' => $store->id, 'day_of_week' => $open_hour['day_of_week']]);
                $open_hour_item->fill($open_hour);
                $open_hour_item->save();
            }

            $contact = StoreContact::firstOrNew(['store_id' => $store->id]);
            $contact->fill(data_get($inputs, 'contact'));
            $contact->save();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        $store->refresh();

        return $store;
    }

    /**
     * @param Store $store
     * @throws CreateException
     */
    public function delete(Store $store)
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $store->contact()->delete();
            $store->open_hours()->delete();

            $address = $store->address;
            //Removing reference to avoid problems
            $address->store_id = null;
            $address->save();

            $store->delete();

            //Remove redundant address if no assignee
            if (!(count($address->pickups) || count($address->dropoffs))) {
                $address->delete();
            }

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }
    }
}

