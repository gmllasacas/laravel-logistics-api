<?php

namespace Tests\Feature;

use App\Jobs\SendEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    /**
     * Test success forgot password
     *
     * @return void
     */
    public function test_create_forgot_token()
    {
        //User from seed
        $data = [
            'email' => 'test@test.com',
        ];

        $response = $this->post(route('password.forgot'), $data);
        $response->assertStatus(200);
        Queue::assertPushed(SendEmail::class);
    }

    /**
     * Test failing validation
     */
    public function test_failed_validation()
    {
        $response = $this->post(route('password.forgot'), [
            'email' => 'wrong_email',
        ]);

        $response->assertStatus(422);
    }
}
