<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MiscellaneousTest extends TestCase
{
    /**
     * Access token
     */
    protected $token;

    /**
     * Test successful get of states list
     */
    public function test_success_get_states_provinces()
    {
        $token = $this->getToken();

        $response = $this->withToken($token)
            ->get(route('misc.state_provinces').'?country_code=US');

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
