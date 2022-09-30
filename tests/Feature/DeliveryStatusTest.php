<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Delivery;
use App\Models\Package;
use App\Models\SpeedService;
use App\Models\User;
use App\Models\EnterpriseSettings;
use App\Models\Store;
use App\Models\ProvinceState;
use App\Models\Country;
use App\Models\OpenHour;
use App\Models\Address;
use App\Repositories\AccountRepository;
use App\Repositories\StoreRepository;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

class DeliveryStatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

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

    /**
     * test should get successful response when the request has auth and valid tracking number on a P2P delivery
     *
     * @return void
     */
    public function testShouldGetSuccessfulResponseWhenTheRequestHasAuthAndValidTrackingNumberOnP2pDelivery()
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
        $tracking_number = $package->tracking_number;

        $responseTrack = $this->withToken($token)
            ->get(route('deliveries.get_delivery_status', ['tracking_number' => $tracking_number]));

        $responseTrack->assertStatus(200);
        $responseTrack->assertJsonStructure([
            'data' => [
                'order_number',
                'tracking_number',
                'weight',
                'weight_uom',
                'status',
                'history',
                'delivery'
            ],
        ]);
    }

    /**
     * test should get successful response when the request has not auth and valid tracking number on a P2P delivery
     *
     * @return void
     */
    public function testShouldGetSuccessfulResponseWhenTheRequestHasNotAuthAndValidTrackingNumberOnP2pDelivery()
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
        $tracking_number = $package->tracking_number;

        $responseTrack = $this->get(route('deliveries.get_delivery_status', ['tracking_number' => $tracking_number]));

        $responseTrack->assertStatus(200);
        $responseTrack->assertJsonStructure([
            'data' => [
                'order_number',
                'tracking_number',
                'weight',
                'weight_uom',
                'status',
                'history',
                'delivery'
            ],
        ]);
    }

    /**
     * test should get invalid response when the request has not auth and invalid tracking number on a P2P delivery
     *
     * @return void
     */
    public function testShouldGetInvalidResponseWhenTheRequestHasNotAuthAndInValidTrackingNumberOnP2pDelivery()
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
        $tracking_number = $package->tracking_number;

        $responseTrack = $this->get(route('deliveries.get_delivery_status', ['tracking_number' => 'XXYY000000000000']));

        $responseTrack->assertStatus(404);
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
