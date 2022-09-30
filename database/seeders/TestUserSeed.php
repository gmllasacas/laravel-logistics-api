<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::query()
            ->where('email', 'test@test.com')
            ->first();

        if (!$user) {
            User::create([
                'full_name' => 'Test User',
                'email' => 'test@test.com',
                'password' => Hash::make('Test123!'),
            ]);
        }
    }
}
