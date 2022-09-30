<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

class AddressBookTest extends TestCase
{
    /**
     * Access token
     */
    protected $token;

    /**
     * Base package payload
     *
     * @var string
     */
    protected $payload = '{
    "type": "dropoff",
    "name": "Test Store",
    "open_hours": [
        {
            "start_time": "12:00",
            "end_time": "20:00",
            "day_of_week": "Mon"
        },
        {
            "start_time": "12:00",
            "end_time": "20:00",
            "day_of_week": "Tue"
        },
        {
            "start_time": "12:00",
            "end_time": "20:00",
            "day_of_week": "Wed"
        }
    ],
    "contact": {
        "first_name": "John",
        "last_name": "Smith",
        "email": "test@test.com",
        "phone_number": "+12312345678",
        "email_enabled": 1,
        "sms_enabled": 0
    },
    "address": {
        "type": "BUSINESS",
        "line1": "Test Address",
        "line2": null,
        "unit_number": null,
        "buzzer_code": "test",
        "location": "test",
        "landmark": "some special instructions",
        "city": "Toronto",
        "postal_zip_code": "M5S",
        "state_province": "CA-ON",
        "country": "CA"
    }
}';

    /**
     * Test successful creating address book store
     */
    public function test_success_create_store()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['store_id'] = Str::random('6');

        $response = $this->withToken($token)
            ->post(route('stores.add'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Test successful updating address book store
     */
    public function test_success_edit_store()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['store_id'] = Str::random('6');

        $response = $this->withToken($token)
            ->post(route('stores.add'), $payload);

        $new_name = 'Test Store Updated';
        $payload['name'] = $new_name;

        $response = $this->withToken($token)
            ->put(route('stores.edit', ['store_id' => $payload['store_id']]), $payload);
        $content = json_decode($response->content(), true);

        $this->assertTrue(data_get($content, 'data.name') == $new_name);
    }

    /**
     * Test successful delete address book store
     */
    public function test_success_delete_store()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);
        $payload['store_id'] = Str::random('6');

        $response = $this->withToken($token)
            ->post(route('stores.add'), $payload);

        $response = $this->withToken($token)
            ->delete(route('stores.delete', ['store_id' => $payload['store_id']]));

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
