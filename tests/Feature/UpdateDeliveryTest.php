<?php

namespace Tests\Feature;

use App\Models\Delivery;
use App\Models\DeliveryStatus;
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

class UpdateDeliveryTest extends TestCase
{
    /**
     * Access token
     */
    protected $token;

    /**
     * Delivery ID
     */
    protected $delivery_id;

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
        "ready_for_pickup": 0,
        "reattempt": 0,
        "esignature": 0
    }';

    protected function setUp(): void
    {
        parent::setUp();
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

        $this->delivery_id = data_get($content, 'data.delivery_id');
    }

    /**
     * test should update the deliveries when the request is correct
     */
    public function testShouldNotUpdateTheDeliveriesWhenTheDateIsInThePast()
    {
        $token = $this->getToken();

        $delivery = Delivery::query()->where('delivery_id', $this->delivery_id)->first();
        $delivery->delivery_date = date('Y-m-d', strtotime('-1 day'));
        $delivery->save();

        $delivery_status['delivery_id'] = $delivery->id;
        $delivery_status['status'] = 'Order Created';
        $delivery_status['status_code'] = 'ORDER_CONFIRMED';
        $delivery_status['status_received_at'] = date('Y-m-d\TH:i:s');
        $delivery_status['last_updated_at'] = date('Y-m-d\TH:i:s');
        $delivery_status['created_at'] = date('Y-m-d\TH:i:s');
        DeliveryStatus::create($delivery_status);

        $payload = [
            'deliveries' => [
                $this->delivery_id
            ]
        ];

        $response = $this->withToken($token)
            ->put(route('deliveries.bulk_ready_for_pickup'), $payload);
        $content = json_decode($response->content(), true);

        $response->assertStatus(400);
    }

    /**
     * test should update the deliveries when the request is correct
     */
    public function testShouldUpdateTheDeliveriesWhenTheRequestIsCorrect()
    {
        $token = $this->getToken();

        $delivery = Delivery::query()->where('delivery_id', $this->delivery_id)->first();
        $delivery->delivery_date = date('Y-m-d');
        $delivery->save();

        $delivery_status['delivery_id'] = $delivery->id;
        $delivery_status['status'] = 'Order Created';
        $delivery_status['status_code'] = 'ORDER_CONFIRMED';
        $delivery_status['status_received_at'] = date('Y-m-d\TH:i:s');
        $delivery_status['last_updated_at'] = date('Y-m-d\TH:i:s');
        $delivery_status['created_at'] = date('Y-m-d\TH:i:s');
        DeliveryStatus::create($delivery_status);

        $payload = [
            'deliveries' => [
                $this->delivery_id
            ]
        ];

        $response = $this->withToken($token)
            ->put(route('deliveries.bulk_ready_for_pickup'), $payload);
        $content = json_decode($response->content(), true);
        $response->assertStatus(200);

        foreach (data_get($content, 'data.deliveries') as $item) {
            $this->assertTrue(data_get($item, 'ready_for_pickup') == 1);
        }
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
