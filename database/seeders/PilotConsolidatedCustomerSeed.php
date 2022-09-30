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
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PilotConsolidatedCustomerSeed extends Seeder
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
        $account->name = 'CDCCustomer';
        $account->save();
        $account->refresh();

        $province = ProvinceState::query()->where('code', 'CA-ON')->first();
        $country = Country::query()->where('code', 'CA')->first();

        //Customer Address
        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'CDCCustomer';
        $address->line1 = '88 Harbord St';
        $address->city = 'Toronto';
        $address->postal_code = 'M5S 1G5';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->save();

        $customer = new Customer();
        $customer->name = 'CDCCustomer';
        $customer->account_id = $account->id;
        $customer->address_id = $address->id;
        $customer->generateCode();
        $customer->save();

        $user = User::create([
            'first_name' => 'XDock',
            'last_name' => 'test',
            'email' => 'orders@gfcrossdock.com',
            'account_id' => $account->id,
            'password' => Hash::make('Test123!'),
        ]);

        $user2 = User::create([
            'first_name' => 'XDock',
            'last_name' => 'test1',
            'email' => 'orders1@gfcrossdock.com',
            'account_id' => $account->id,
            'password' => Hash::make('Test123!'),
        ]);

        $speed = SpeedService::query()->where('delivery_speed', SpeedService::SPEED['SCHEDULED'])->first();
        $account->speed_services()->sync($speed->id);

        //Store Address
        $address = new Address();
        $address->type = Address::TYPE['BUSINESS'];
        $address->name = 'CDCCustomer';
        $address->line1 = '88 Harbord St';
        $address->city = 'Toronto';
        $address->postal_code = 'M5S 1G5';
        $address->province_state_id = $province->id;
        $address->country_id = $country->id;
        $address->save();

        $store = new Store();
        $store->type = Store::TYPE['pickup'];
        $store->name = 'CDCCustomer';
        $store->customer_id = $customer->id;
        $store->address_id = $address->id;
        $store->store_id = 'PP02';
        $store->save();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        //UTC Time
        foreach ($days as $day) {
            $hours = new OpenHour();
            $hours->store_id = $store->id;
            $hours->day_of_week = $day;
            $hours->start_time = '12:00:00';
            $hours->end_time = '20:00:00';
            $hours->save();
        }

        $contact = new StoreContact();
        $contact->first_name = 'Aidan';
        $contact->last_name = 'Pascoe';
        $contact->email = 'orders@pianopianotherestaurant.com';
        $contact->phone_number = '416-317-7873';
        $contact->store_id = $store->id;
        $contact->save();

        $contact = new StoreContact();
        $contact->first_name = 'Vida';
        $contact->phone_number = '647-580-6529';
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
            [
                'name' => "Piano Piano - Mount Pleasant",
                'line1' => "623 Mount Pleasant Road",
                'city' => "Toronto",
                'postal_code' => "M4S 2M9",
                'start_time' => '18:00:00',
                'end_time' => '20:00:00',
                'first_name' => null,
                'last_name' => null,
                'phone_number' => '+14164839789',
                'email' => null,
            ],
            [
                'name' => "Summerhill Market - Forest Hill",
                'line1' => "484 Eglinton Avenue West",
                'city' => "Toronto",
                'postal_code' => "M5N 1A5",
                'start_time' => '11:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Luka',
                'last_name' => null,
                'phone_number' => '+14169412574',
                'email' => 'Luka@Summerhillmarket.com',
            ],
            [
                'name' => "Summerhill Market - Rosedale",
                'line1' => "446 Summerhill Avenue",
                'city' => "Toronto",
                'postal_code' => "M4W 2E4",
                'start_time' => '11:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'John',
                'last_name' => null,
                'phone_number' => '+14169212714',
                'email' => 'John@Summerhillmarket.com',
            ],
            [
                'name' => "Cheese Boutique",
                'line1' => "45 Ripley Ave",
                'city' => "Toronto",
                'postal_code' => "M6S 3P2",
                'start_time' => '13:00:00',
                'end_time' => '21:00:00',
                'first_name' => 'Joy',
                'last_name' => null,
                'phone_number' => '+14167626292',
                'email' => 'orders@cheeseboutique.com',
            ],
            [
                'name' => "La Ferme",
                'line1' => "39 Townsley Street",
                'city' => "Toronto",
                'postal_code' => "M6N 1M7",
                'start_time' => '13:00:00',
                'end_time' => '19:00:00',
                'first_name' => 'Ban', //maybe Ben?
                'last_name' => null,
                'phone_number' => null,
                'email' => 'Ben@lfbr.ca',
            ],
            [
                'name' => "Daniel et Daniel",
                'line1' => "248 Carlton Street",
                'city' => "Toronto",
                'postal_code' => "M5A 2L1",
                'start_time' => '14:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Ken',
                'last_name' => null,
                'phone_number' => '+14169689275',
                'email' => 'ken@danieletdaniel.ca',
            ],
            [
                'name' => "Rowe Farms - Danforth",
                'line1' => "448 Danforth Avenue",
                'city' => "Toronto",
                'postal_code' => "M4K 1P4",
                'start_time' => '15:00:00',
                'end_time' => '18:00:00',
                'first_name' => 'Steve',
                'last_name' => null,
                'phone_number' => '+14169014383',
                'email' => 'steve.galajda@rowefarms.ca',
            ],
            [
                'name' => "Rowe Farms - Bloor West",
                'line1' => "2230 Bloor Street West",
                'city' => "Toronto",
                'postal_code' => "M6S 1N6",
                'start_time' => '15:00:00',
                'end_time' => '22:00:00',
                'first_name' => 'Sydney',
                'last_name' => null,
                'phone_number' => '+14167664383',
                'email' => 'sydney.jacobson@rowefarms.ca',
            ],
            [
                'name' => "Rowe Farms - Roncesvalles",
                'line1' => "105 Roncesvalles Avenue",
                'city' => "Toronto",
                'postal_code' => "M6R 2K9",
                'start_time' => '15:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Burns',
                'last_name' => 'David',
                'phone_number' => '+14165884383',
                'email' => 'daria.tkachenko@rowefarms.ca',
            ],
            [
                'name' => "Summerhill Market - Annex",
                'line1' => "1014 Bathurst St",
                'city' => "Toronto",
                'postal_code' => "M5R 3G7",
                'start_time' => '15:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'AJ',
                'last_name' => null,
                'phone_number' => '+14163501678',
                'email' => 'AJ@Summerhillmarket.com',
            ],
            [
                'name' => "Rowe Farms - The Beach",
                'line1' => "2120 Queen Street East",
                'city' => "Toronto",
                'postal_code' => "M4E 1E2",
                'start_time' => '15:00:00',
                'end_time' => '20:00:00',
                'first_name' => 'Veronica',
                'last_name' => null,
                'phone_number' => '+14166994383',
                'email' => 'veronica.stratton@rowefarms.ca',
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
