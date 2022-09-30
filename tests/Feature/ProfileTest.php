<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    /**
     * Access token
     */
    protected $token;

    /**
     * Test successful enterprise settings updates
     */
    public function test_success_enterprise_settings_updates()
    {
        $token = $this->getToken();
        $payload = [
            'no_of_reattempts' => 2,
            'same_day_reattempts' => 1,
            'next_day_reattempts' => 1,
            'reattempts_interval' => 3,
            'esign' => 1
        ];

        $response = $this->withToken($token)
            ->put(route('profile.update_enterprise_settings'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Test failed enterprise settings updates
     */
    public function test_failed_enterprise_settings_updates()
    {
        $token = $this->getToken();
        $payload = [
            'no_of_reattempts' => -1,
            'same_day_reattempts' => 2,
            'next_day_reattempts' => 2,
            'reattempts_interval' => -1,
            'esign' => -1
        ];

        $response = $this->withToken($token)
            ->put(route('profile.update_enterprise_settings'), $payload);

        $content = json_decode($response->getContent(), true);

        $this->assertCount(5, data_get($content, 'errors'));
    }


    /**
     * Test should update successfully the order type settings when the request is correct
     */
    public function testShouldUpdateSuccessfullyOrderTypeSettingsWhenTheRequestIsCorrect()
    {
        $token = $this->getToken();
        $payload = [
            'types' => [
                'PP',
                'CD'
            ]
        ];

        $response = $this->withToken($token)
            ->put(route('profile.update_order_type_settings'), $payload);

        $response->assertStatus(200);
    }

    /**
     * Test should not update the order type settings when the request is incorrect
     */
    public function testShouldNotUpdateOrderTypeSettingsWhenTheRequestIsIncorrect()
    {
        $token = $this->getToken();
        $payload = [
            'types' => [
                'incorrect_type'
            ]
        ];

        $response = $this->withToken($token)
            ->put(route('profile.update_order_type_settings'), $payload);

        $response->assertStatus(422);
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
