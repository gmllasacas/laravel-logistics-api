<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class SavedPackages extends TestCase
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
    "name": "Spirit II E-92",
    "description": "Propane Grill",
    "value": "100.00",
    "value_currency": "USD",
    "weight": "10.10",
    "weight_uom": "KG",
    "length": "25",
    "width": "5",
    "height": "25",
    "dimension_uoms": "IN",
    "special_instructions": [
        "HAZARDOUS",
        "FRAGILE"
    ]
}';

    /**
     * Test successful creating of the test package
     */
    public function test_success_create_saved_package()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);

        $response = $this->withToken($token)
            ->post(route('packages.create_sample'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Test successful updating saved package field
     */
    public function test_success_edit_saved_package()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);

        $response = $this->withToken($token)
            ->post(route('packages.create_sample'), $payload);

        $content = json_decode($response->content(), true);
        $package_id = data_get($content, 'data.id');

        $new_name = 'Spirit II E-92 Updated';
        $payload['name'] = $new_name;

        $response = $this->withToken($token)
            ->put(route('packages.update_sample', ['package_id' => $package_id]), $payload);
        $content = json_decode($response->content(), true);

        $this->assertTrue(data_get($content, 'data.name') == $new_name);
    }

    /**
     * Test successful delete saved package
     */
    public function test_success_delete_saved_package()
    {
        $token = $this->getToken();
        $payload = json_decode($this->payload, true);

        $response = $this->withToken($token)
            ->post(route('packages.create_sample'), $payload);

        $content = json_decode($response->content(), true);
        $package_id = data_get($content, 'data.id');

        $response = $this->withToken($token)
            ->delete(route('packages.delete_sample', ['package_id' => $package_id]));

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
