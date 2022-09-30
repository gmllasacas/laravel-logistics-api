<?php

namespace Tests\Feature;

use App\Models\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    /**
     * Test success reset password
     *
     * @return void
     */
    public function test_reset_token()
    {
        //Create test reset token for user from seed
        $reset_token = new PasswordReset();
        $reset_token->email = 'test@test.com';
        $reset_token->generateToken();
        $reset_token->save();

        $response = $this->post(route('password.reset'), [
            'token' => $reset_token->token,
            'password' => 'Test123!',
        ]);

        $response->assertStatus(200);
    }

    /**
     * Test wrong format password
     *
     * @return void
     */
    public function test_wrong_password()
    {
        //Create test reset token for user from seed
        $reset_token = new PasswordReset();
        $reset_token->email = 'test@test.com';
        $reset_token->generateToken();
        $reset_token->save();

        $response = $this->post(route('password.reset'), [
            'token' => $reset_token->token,
            'password' => 'Test1234',
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test failing validation
     */
    public function test_failed_validation()
    {
        $response = $this->post(route('password.reset'), [
            'token' => 'wrong_token',
            'password' => '123123',
        ]);

        $response->assertStatus(422);
    }
}
