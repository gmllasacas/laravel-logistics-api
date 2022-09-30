<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MyAndIhabUserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account = Account::query()->where('name', 'Piano Piano')->first();

        if ($account) {
            $user = User::query()->where('email', 'user1@example.com')->first();

            if (!$user) {
                User::create([
                    'full_name' => 'Demo User One',
                    'email' => 'user1@example.com',
                    'account_id' => $account->id,
                    'password' => Hash::make('Test123!'),
                ]);
            }

            $user = User::query()->where('email', 'user2@example.com')->first();
            if (!$user) {
                User::create([
                    'full_name' => 'Demo User Two',
                    'email' => 'user2@example.com',
                    'account_id' => $account->id,
                    'password' => Hash::make('Test123!'),
                ]);
            }
        }
    }
}
