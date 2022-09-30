<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GetTokenTest extends TestCase
{
    /**
     * Test success get token
     *
     * @return void
     */
    public function test_get_login_token()
    {
        //User from seed
        $data = [
            'email' => 'test@test.com',
            'password' => 'Test123!'
        ];

        $response = $this->post(route('api_login'), $data);

        $response->assertStatus(200);
    }

    /**
     * Test with wrong password
     */
    public function test_failed_validation()
    {
        $data = [
            'email' => 'test@test.com',
            'password' => '123123'
        ];

        $response = $this->post(route('api_login'), $data);

        $response->assertStatus(403);
    }
}
