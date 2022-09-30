<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Address;
use App\Models\Country;
use App\Models\Customer;
use App\Models\OpenHour;
use App\Models\ProvinceState;
use App\Models\SpeedService;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PilotCustomerSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account = new Account();
        //fix because seed earlier than migration which changes GUID to autoincremental
        $account->id = 2;
        $account->name = 'Piano Piano';
        $account->save();
        $account = Account::query()->where('name', 'Piano Piano')->first();

        $province = ProvinceState::query()->where('code', 'CA-ON')->first();
        $country = Country::query()->where('code', 'CA')->first();

        //Customer Address
        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'Pianno Pianno';
        $address->line1 = '88 Harbord St';
        $address->city = 'Toronto';
        $address->postal_code = 'M5S 1G5';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->save();

        $customer = new Customer();
        $customer->name = 'Piano Piano';
        $customer->account_id = $account->id;
        $customer->address_id = $address->id;
        $customer->generateCode();
        $customer->save();

        $user = User::create([
            'full_name' => 'Brendan Piunno',
            'email' => 'brendan@pianopianotherestaurant.com',
            'account_id' => $account->id,
            'password' => Hash::make('Test123!'),
        ]);

        $user2 = User::create([
            'full_name' => 'Aidan Pascoe',
            'email' => 'orders@pianopianotherestaurant.com',
            'account_id' => $account->id,
            'password' => Hash::make('Test123!'),
        ]);

        $speed = SpeedService::query()->where('delivery_speed', SpeedService::SPEED['SCHEDULED'])->first();
        $account->speed_services()->sync($speed->id);

        //Store Address
        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'Pianno Pianno';
        $address->line1 = '88 Harbord St';
        $address->city = 'Toronto';
        $address->postal_code = 'M5S 1G5';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->save();

        $store = new Store();
        $store->name = 'Piano Piano';
        $store->customer_id = $customer->id;
        $store->address_id = $address->id;
        $store->store_id = 'PP01';
        $store->save();

        //UTC Time
        $hours = new OpenHour();
        $hours->store_id = $store->id;
        $hours->start_time = '12:00:00';
        $hours->end_time = '20:00:00';
        $hours->save();
    }
}
