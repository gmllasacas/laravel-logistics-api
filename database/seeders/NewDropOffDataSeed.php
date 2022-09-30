<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Customer;
use App\Models\OpenHour;
use App\Models\ProvinceState;
use App\Models\Store;
use App\Models\StoreContact;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NewDropOffDataSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customer = Customer::query()->where('name', 'Piano Piano')->first();

        if ($customer) {
            $data = [
                [
                    'name' => "Summerhill Market - Sherwood",
                    'line1' => "1054 Mt. Pleasant Road",
                    'city' => "Toronto",
                    'postal_code' => "M4P 2M4",
                    'start_time' => '12:00:00',
                    'end_time' => '21:00:00',
                    'first_name' => 'Summerhill Mkt - Sherwood',
                    'last_name' => null,
                    'phone_number' => '+14164854471',
                    'email' => null,
                ],
                [
                    'name' => "Praise Bottle Shop",
                    'line1' => "828 Bloor street W",
                    'city' => "Toronto",
                    'postal_code' => "M6G 1M2",
                    'start_time' => '15:00:00',
                    'end_time' => '18:00:00',
                    'first_name' => 'PBS',
                    'last_name' => null,
                    'phone_number' => '+16476689940',
                    'email' => null,
                ],
                [
                    'name' => "KIIN - SELVA",
                    'line1' => "225 RICHMOND STREET WEST",
                    'unit_number' => 'B-01',
                    'city' => "Toronto",
                    'postal_code' => "M5V 1W2",
                    'start_time' => '18:00:00',
                    'end_time' => '22:00:00',
                    'first_name' => 'Daniel Miranda',
                    'last_name' => null,
                    'phone_number' => '+16472341199',
                    'email' => null,
                ],
                [
                    'name' => "Good Good",
                    'line1' => "410 Adelaide Street W",
                    'city' => "Toronto",
                    'postal_code' => "M5V 1S8",
                    'start_time' => '13:00:00',
                    'end_time' => '22:00:00',
                    'first_name' => 'Good Good',
                    'last_name' => null,
                    'phone_number' => '+14165191788',
                    'email' => null,
                ],
            ];

            try {
                $province = ProvinceState::query()->where('code', 'CA-ON')->first();
                $country = Country::query()->where('code', 'CA')->first();

                foreach ($data as $item) {
                    $address = new Address();
                    $address->type = 'business';
                    $address->name = $item['name'];
                    $address->line1 = $item['line1'];
                    $address->unit_number = data_get($item, 'unit_number');
                    $address->city = $item['city'];
                    $address->postal_code = $item['postal_code'];
                    $address->province_state_id = $province->id;
                    $address->country_id = $country->id;
                    $address->save();

                    $store = new Store();
                    $store->type = Store::TYPE['dropoff'];
                    $store->name = $item['name'];
                    $store->customer_id = $customer->id;
                    $store->address_id = $address->id;
                    $store->generateStoreId();
                    $store->save();

                    $hours = new OpenHour();
                    $hours->store_id = $store->id;
                    $hours->start_time = $item['start_time'];
                    $hours->end_time = $item['end_time'];
                    $hours->save();

                    $contact = new StoreContact();
                    $contact->first_name = $item['first_name'];
                    $contact->last_name = $item['last_name'];
                    $contact->email = $item['email'];
                    $contact->phone_number = $item['phone_number'];
                    $contact->store_id = $store->id;
                    $contact->save();
                }
            } catch (\Throwable $e) {
                echo $e->getMessage().PHP_EOL;
            }
        }
    }
}
