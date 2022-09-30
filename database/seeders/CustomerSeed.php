<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Country;
use App\Models\Customer;
use App\Models\SpeedService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account = Account::query()->where('name', 'Test')->first();

        if ($account) {
            try {
                $customer = new Customer();
                $customer->name = 'Test Customer';
                $customer->account_id = $account->id;
                $customer->generateCode();
                $customer->save();
            } catch (\Throwable $e) {
                echo $e->getMessage().PHP_EOL;
            }
        }
    }
}
