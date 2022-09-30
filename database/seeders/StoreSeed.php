<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Country;
use App\Models\Customer;
use App\Models\ProvinceState;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StoreSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customer = Customer::query()->where('name', 'Test Customer')->first();

        if ($customer) {
            try {
                $province = ProvinceState::query()->where('code', 'CA-ON')->first();
                $country = Country::query()->where('code', 'CA')->first();

                $address = new Address();
                $address->type = 'business';
                $address->name = 'Pianno Pianno';
                $address->line1 = '88 Harbord St';
                $address->line2 = 'Building A';
                $address->location = 'Backdoor Entrance';
                $address->landmark = 'Beside garbage bins';
                $address->city = 'Toronto';
                $address->postal_code = 'M5S';
                $address->province_state_id = $province->id;
                $address->country_id = $country->id;
                $address->save();

                $store = new Store();
                $store->name = 'Test store';
                $store->customer_id = $customer->id;
                $store->address_id = $address->id;
                $store->generateStoreId();
                $store->save();
            } catch (\Throwable $e) {
                echo $e->getMessage().PHP_EOL;
            }
        }
    }
}
