<?php

namespace Tests\Feature;

use App\Models\Delivery;
use App\Models\Package;
use App\Models\SpeedService;
use App\Models\User;
use App\Models\EnterpriseSettings;
use App\Models\OrderTypeSettings;
use App\Models\Store;
use App\Repositories\AccountRepository;
use App\Repositories\StoreRepository;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateDeliveryTest extends TestCase
{
    //protected function setUp(): void
    //{
    //    $this->markTestSkipped('Skipping until FE make origin_code optional');
    //}

    /**
     * Access token
     */
    protected $token;

    /**
     * Base payload JSON
     */
    protected $payload = '{
        "delivery_windows": [
            {
                "start_datetime": "",
                "end_datetime": ""
            }
        ],
        "speed_service": "",
        "pickup": {
            "address": {
                "type": "BUSINESS",
                "name": "Pianno Pianno",
                "address_line1": "1579 Carronbridge Circle",
                "address_line2": "Kanata",
                "location": "Front door",
                "landmark": "Beside tree",
                "city": "Ottawa",
                "state_province": "CA-ON",
                "country": "CA",
                "postal_zip_code": "K2M"
            },
            "pick_up_phone_number":"+16132522610",
            "contacts": [
                {
                    "type": "BUSINESS",
                    "first_name": "Brenden",
                    "last_name": "Piunno",
                    "notification_type": "EMAIL",
                    "phone_number": "+18779876543",
                    "email": "shipping@company.com"
                },
                {
                    "type": "PERSON",
                    "first_name": "Brenden",
                    "last_name": "Piunno",
                    "notification_type": "SMS",
                    "phone_number": "+18771231212",
                    "email": "jdoe123@company.com"
                }
            ]
        },
        "dropoff": {
            "address": {
                "name": "Freshco",
                "type": "BUSINESS",
                "address_line1": "1575 Carronbridge Circle",
                "address_line2": "Ottawa, Ontario",
                "unit_number": "",
                "buzzer_code": "",
                "location": "Backdoor Entrance",
                "landmark": "Beside garbage bins",
                "city": "Ottawa",
                "state_province": "CA-ON",
                "country": "CA",
                "postal_zip_code": "K2M"
            },
            "consignee_phone_number":"+16132522618",
            "consignee_email":"consignee@example.com",
            "consignee_first_name":"Test",
            "consignee_last_name":"Tester",
            "contacts": [
                {
                    "type": "BUSINESS",
                    "first_name": "John",
                    "last_name": "Doe",
                    "notification_type": "SMS",
                    "phone_number": "+18779876543",
                    "email": "shipping@company.com"
                },
                {
                    "type": "PERSON",
                    "first_name": "John",
                    "last_name": "Doe",
                    "notification_type": "NONE",
                    "phone_number": "+18771231212",
                    "email": "jdoe123@company.com"
                }
            ]
        },
        "packages": [
            {
                "order_number": "WP2333521",
                "tracking_number": "",
                "name": "Spirit II E-92",
                "description": "Propane Grill",
                "quantity": 1,
                "value": "100.00",
                "value_currency": "USD",
                "weight": "10.10",
                "weight_uom": "LBS",
                "dimensions": {
                    "length": "25",
                    "width": "25",
                    "height": "25",
                    "uom": "IN"
                },
                "special_instructions": {
                    "fragile": 1,
                    "hazardous": 1,
                    "stackable": 1
                }
            }
        ],
        "special_instructions": "cash on delivery!",
        "ready_for_pickup": 1,
        "reattempt": 0,
        "esignature": 0
    }';

    protected $store_payload = '{
        "open_hours": [
            {
                "day_of_week": "Sun",
                "start_time": "08:00",
                "end_time": "16:00",
                "pickup_start": "09:00",
                "pickup_end": "12:00"
            },
            {
                "day_of_week": "Mon",
                "start_time": "08:00",
                "end_time": "16:00"
            },
            {
                "day_of_week": "Tue",
                "start_time": "08:00",
                "end_time": "16:00"
            },
            {
                "day_of_week": "Wed",
                "start_time": "08:00",
                "end_time": "16:00"
            },
            {
                "day_of_week": "Thu",
                "start_time": "08:00",
                "end_time": "16:00"
            },
            {
                "day_of_week": "Fri",
                "start_time": "08:00",
                "end_time": "16:00"
            },
            {
                "day_of_week": "Sat",
                "start_time": "08:00",
                "end_time": "16:00"
            }
        ],
        "name": "Test Store",
        "type": "pickup",
        "cut_off": "20:00",
        "loading_time": 40,
        "max_vehicles": 3,
        "address": {
            "buzzer_code": "123",
            "city": "Los Angeles",
            "country": "US",
            "line1": "123 Main Street",
            "line2": "",
            "state_province": "US-CA",
            "type": "BUSINESS",
            "postal_zip_code": "90132"
        },
        "contact": {
            "first_name": "Test",
            "last_name": "Test",
            "email": "test@test.com",
            "phone_number": "+11234567890",
            "email_enabled": 0,
            "sms_enabled": 0
        }
    }';

    /**
     * Success creating of delivery Same Day
     *
     * @return void
     */
    public function test_success_same_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+4 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+5 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Check delivery_date of delivery Same Day
     *
     * @return void
     */
    public function test_delivery_date_same_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+4 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+5 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $date = new Carbon(date('Y-m-d'));

        $this->assertTrue($date->equalTo(data_get($content, 'data.delivery_date')));
    }

    /**
     * Invalid creating of delivery Same Day
     *
     * @return void
     */
    public function test_failed_same_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+12 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+20 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $this->assertTrue(isset($content['errors']['delivery_windows.0.end_datetime']));
    }

    /**
     * Success creating of delivery Express
     *
     * @return void
     */
    public function test_success_express()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+2 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+3 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['EXPRESS'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Check delivery_date of delivery Express
     *
     * @return void
     */
    public function test_delivery_date_express()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+2 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+3 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['EXPRESS'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $date = new Carbon(date('Y-m-d'));

        $this->assertTrue($date->equalTo(data_get($content, 'data.delivery_date')));
    }

    /**
     * Invalid creating of delivery Express
     *
     * @return void
     */
    public function test_failed_express()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+12 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+20 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $this->assertTrue(isset($content['errors']['delivery_windows.0.end_datetime']));
    }

    /**
     * Success creating of delivery Next Day
     *
     * @return void
     */
    public function test_success_next_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\T15:00:00', strtotime('+1 day'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\T18:00:00', strtotime('+1 day'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['NEXT_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Check delivery_date of delivery Next Day
     *
     * @return void
     */
    public function test_delivery_date_next_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\T15:00:00', strtotime('+1 day'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\T18:00:00', strtotime('+1 day'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['NEXT_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $date = new Carbon(date('Y-m-d', strtotime('+1 day')));

        $this->assertTrue($date->equalTo(data_get($content, 'data.delivery_date')));
    }

    /**
     * Invalid creating of delivery Same Day
     *
     * @return void
     */
    public function test_failed_next_day()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+4 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+6 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['NEXT_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $this->assertTrue(isset($content['errors']['delivery_windows.0.start_datetime']));
    }

    /**
     * Success creating of delivery Scheduled
     *
     * @return void
     */
    public function test_success_scheduled()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\T12:00:00', strtotime('+2 days'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\T20:00:00', strtotime('+2 days'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SCHEDULED'];
        $payload['delivery_date'] = date('Y-m-d', strtotime('+2 days'));

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Check delivery_date of delivery Scheduled
     *
     * @return void
     */
    public function test_delivery_date_scheduled()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\T12:00:00', strtotime('+2 days'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\T20:00:00', strtotime('+2 days'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SCHEDULED'];
        $payload['delivery_date'] = date('Y-m-d', strtotime('+2 days'));

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $date = new Carbon($payload['delivery_date']);

        $this->assertTrue($date->equalTo(data_get($content, 'data.delivery_date')));
    }

    /**
     * Invalid creating of delivery Scheduled
     *
     * @return void
     */
    public function test_failed_scheduled()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+2 days'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+2 days'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SCHEDULED'];
        $payload['delivery_date'] = date('Y-m-d', strtotime('+3 days'));

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $this->assertTrue(isset($content['errors']['delivery_windows.0.start_datetime']));
    }

    /**
     * Validate auth required
     *
     * @return void
     */
    public function test_validate_auth()
    {
        $payload = json_decode($this->payload, true);

        $response = $this->post(route('delivery.create_deliveries'), $payload);

        $response->assertStatus(401);
    }

    /**
     * validate tracking number generate
     *
     * @return void
     */
    public function test_tracking_number()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+4 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+5 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);
        $delivery_id = data_get($content, 'data.delivery_id');

        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();
        $package = Package::query()->where('delivery_id', $delivery->id)->first();

        $this->assertTrue(strlen($package->tracking_number) == 18);
    }

    /**
     * Test P2P missed cut off time
     */
    public function test_p2p_cut_off_time()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+4 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+5 hours'));
        $payload['packages'][0]['order_number'] = Str::random();
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];

        SpeedService::query()
            ->where('delivery_speed', SpeedService::SPEED['SAME_DAY'])
            ->update(['p2p_cut_off' => date('H:i:s', strtotime('-1 hour'))]);

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        SpeedService::query()
            ->where('delivery_speed', SpeedService::SPEED['SAME_DAY'])
            ->update(['p2p_cut_off' => null]);

        $response->assertStatus(400);
    }

    /**
     * Invalid creating a delivery with esignature flag when is not available for the user
     */
    public function testShouldFailAtCreateDeliveryWithEsignatureFlagWhenIsNotAvailableForTheUser()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['esignature'] = "1";
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+7 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+8 hours'));

        $user = User::query()->where('email', 'test@test.com')->first();

        $customer = $user->account->customer;
        $enterprise_settings = EnterpriseSettings::query()->where('customer_id', $customer->id)->first();
        $enterprise_settings->esign = 0;
        $enterprise_settings->save();

        $account_id = $user->account_id;

        $speed_subscription = AccountRepository::getSpeedServiceSubscription($account_id, SpeedService::SPEED['SAME_DAY']);
        $speed_subscription->consolidated_cut_off = null;
        $speed_subscription->save();

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $response->assertStatus(400);
    }

    /**
     * Invalid creating a delivery with reattempt flag when is not available for the user
     */
    public function testShouldFailAtCreateDeliveryWithReattemptFlagWhenIsNotAvailableForTheUser()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['reattempt'] = "1";
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+7 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+8 hours'));

        $user = User::query()->where('email', 'test@test.com')->first();

        $customer = $user->account->customer;
        $enterprise_settings = EnterpriseSettings::query()->where('customer_id', $customer->id)->first();
        $enterprise_settings->no_of_reattempts = 0;
        $enterprise_settings->save();

        $account_id = $user->account_id;

        $speed_subscription = AccountRepository::getSpeedServiceSubscription($account_id, SpeedService::SPEED['SAME_DAY']);
        $speed_subscription->consolidated_cut_off = null;
        $speed_subscription->save();

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $response->assertStatus(400);
    }

    /**
     * test should fail at creating a delivery when order type is not available for the user
     */
    public function testShouldFailAtCreatingDeliveryWhenOrderTypeNotAvailableForTheUser()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+7 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+8 hours'));
        $payload['packages'][0]['order_number'] = 'WP' . random_int(100000, 999999);

        $user = User::query()->where('email', 'test@test.com')->first();

        $customer = $user->account->customer;

        $order_type_settings = OrderTypeSettings::query()->where('customer_id', $customer->id)->first();
        $order_type_settings->type = 'LM';
        $order_type_settings->save();

        $account_id = $user->account_id;

        $speed_subscription = AccountRepository::getSpeedServiceSubscription($account_id, SpeedService::SPEED['SAME_DAY']);
        $speed_subscription->consolidated_cut_off = null;
        $speed_subscription->save();

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $response->assertStatus(400);
    }

    /**
     * test should create a delivery when order type is available for the user
     */
    public function testShouldCreateDeliveryWhenOrderTypeAvailableForTheUser()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['speed_service'] = SpeedService::SPEED['SAME_DAY'];
        $payload['delivery_windows'][0]['start_datetime'] = date('Y-m-d\TH:i:s', strtotime('+7 hours'));
        $payload['delivery_windows'][0]['end_datetime'] = date('Y-m-d\TH:i:s', strtotime('+8 hours'));
        $payload['packages'][0]['order_number'] = 'WP' . random_int(100000, 999999);

        $user = User::query()->where('email', 'test@test.com')->first();

        $customer = $user->account->customer;

        $order_type_settings = OrderTypeSettings::query()->where('customer_id', $customer->id)->first();
        $order_type_settings->type = 'PP';
        $order_type_settings->save();

        $account_id = $user->account_id;

        $speed_subscription = AccountRepository::getSpeedServiceSubscription($account_id, SpeedService::SPEED['SAME_DAY']);
        $speed_subscription->consolidated_cut_off = null;
        $speed_subscription->save();

        $response = $this->withToken($token)
            ->post(route('delivery.create_deliveries'), $payload);

        $content = json_decode($response->content(), true);

        $response->assertStatus(200);
    }

    /**
     * Getting access token
     *
     * @return string
     */
    protected function getToken()
    {
        if ($this->token) {
            return $this->token;
        } else {
            //User from seed
            $data = [
                'email' => 'test@test.com',
                'password' => 'Test123!'
            ];

            $token = Auth::attempt($data);
            $this->token = $token;

            return $token;
        }
    }
}
