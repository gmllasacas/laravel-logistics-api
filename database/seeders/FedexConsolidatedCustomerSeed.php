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
use App\Models\StoreContact;
use App\Models\User;
use App\Models\EnterpriseSettings;
use App\Models\OrderTypeSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FedexConsolidatedCustomerSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account = new Account();
        $account->generateGuid();
        $account->name = 'FedEx';
        $account->save();
        $account->refresh();

        $province = ProvinceState::query()->where('code', 'US-GA')->first();
        $country = Country::query()->where('code', 'US')->first();

        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'FedEx';
        $address->line1 = '535 Macon Street';
        $address->city = 'MacDonough';
        $address->postal_code = '30253';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->save();

        $customer = new Customer();
        $customer->name = 'FedEx';
        $customer->account_id = $account->id;
        $customer->address_id = $address->id;
        $customer->generateCode();
        $customer->save();

        $enterprise_settings = new EnterpriseSettings();
        $enterprise_settings->customer_id = $customer->id;
        $enterprise_settings->save();

        $order_type_settings = new OrderTypeSettings();
        $order_type_settings->customer_id = $customer->id;
        $order_type_settings->type = 'FX';
        $order_type_settings->save();

        $user = User::create([
            'first_name' => 'FedEx',
            'last_name' => 'test',
            'email' => 'fedexorders@gfcrossdock.com',
            'account_id' => $account->id,
            'password' => Hash::make('Test123!'),
        ]);

        $speed = SpeedService::query()->where('delivery_speed', SpeedService::SPEED['SCHEDULED'])->first();
        $account->speed_services()->sync($speed->id);

        $store = new Store();
        $store->type = Store::TYPE['pickup'];
        $store->name = 'FedEx Customer';
        $store->customer_id = $customer->id;
        $store->address_id = null;
        $store->store_id = 'FedEx_300';
        $store->save();

        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'FedEx Customer';
        $address->line1 = '535 Macon Street';
        $address->city = 'MacDonough';
        $address->postal_code = '30253';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->store_id = $store->id;
        $address->save();

        $store->address_id = $address->id;
        $store->save();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        foreach ($days as $day) {
            $hours = new OpenHour();
            $hours->store_id = $store->id;
            $hours->day_of_week = $day;
            $hours->start_time = '09:00:00';
            $hours->end_time = '20:00:00';
            $hours->save();
        }

        $contact = new StoreContact();
        $contact->first_name = 'Aidan';
        $contact->last_name = 'Pascoe';
        $contact->email = 'fedexorders@pianopianotherestaurant.com';
        $contact->phone_number = '416-317-7873';
        $contact->store_id = $store->id;
        $contact->save();

        $data = [
            [
                'name' => "Bruno's Fine Foods - North York",
                'line1' => "2055 Avenue Road",
                'city' => "North York",
                'postal_code' => "M5M 4A7",
                'start_time' => '12:00:00',
                'end_time' => '22:00:00',
                'first_name' => 'James',
                'last_name' => 'Stuart',
                'phone_number' => '+14164815530',
                'email' => 'avenue@brunosfinefoods.ca',
            ],
            [
                'name' => "Bruno's Fine Foods - Etobicoke",
                'line1' => "4242 Dundas Street West",
                'city' => "Etobicoke",
                'postal_code' => "M8X 1Y6",
                'start_time' => '12:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Bollos',
                'last_name' => null,
                'phone_number' => '+14162341106',
                'email' => 'Bruno@Bellnet.ca',
            ],
            [
                'name' => "McEwan Fine Foods",
                'line1' => "38 Karl Fraser Rd",
                'city' => "North York",
                'postal_code' => "M3C 0H7",
                'start_time' => '12:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Jesse',
                'last_name' => null,
                'phone_number' => '+14164446262',
                'email' => 'grocerydm@mcewanfoods.com',
            ],
            [
                'name' => "Osteria Rialto",
                'line1' => "1006A Bloor Street West",
                'city' => "Toronto",
                'postal_code' => "M6H 1M2",
                'start_time' => '15:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Brian',
                'last_name' => null,
                'phone_number' => '+14163068124',
                'email' => 'wineshop@paradiseonbloor.com',
            ],
            [
                'name' => "Bruno's Fine Foods - Toronto",
                'line1' => "1882 Queen Street East",
                'city' => "Toronto",
                'postal_code' => "M4M 1L4",
                'start_time' => '12:00:00',
                'end_time' => '20:00:00',
                'first_name' => null,
                'last_name' => null,
                'phone_number' => '+14162471991',
                'email' => 'Queen@brunosfinefoods.ca',
            ],
        ];

        try {
            $province = ProvinceState::query()->where('code', 'US-GA')->first();
            $country = Country::query()->where('code', 'US')->first();

            foreach ($data as $item) {
                $store = new Store();
                $store->type = Store::TYPE['dropoff'];
                $store->name = $item['name'];
                $store->customer_id = $customer->id;
                $store->address_id = null;
                $store->generateStoreId();
                $store->save();

                $address = new Address();
                $address->type = 'business';
                $address->name = $item['name'];
                $address->line1 = $item['line1'];
                $address->city = $item['city'];
                $address->postal_code = $item['postal_code'];
                $address->province_state_id = $province->id;
                $address->country_id = $country->id;
                $address->store_id = $store->id;
                $address->save();

                $store->address_id = $address->id;
                $store->save();

                foreach ($days as $day) {
                    $hours = new OpenHour();
                    $hours->store_id = $store->id;
                    $hours->day_of_week = $day;
                    $hours->start_time = $item['start_time'];
                    $hours->end_time = $item['end_time'];
                    $hours->save();
                }

                $contact = new StoreContact();
                $contact->first_name = $item['first_name'];
                $contact->last_name = $item['last_name'];
                $contact->email = $item['email'];
                $contact->phone_number = $item['phone_number'];
                $contact->store_id = $store->id;
                $contact->save();
            }
        } catch (\Throwable $e) {
            echo $e->getMessage() . PHP_EOL;
        }
    }
}
