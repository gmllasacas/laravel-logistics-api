<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Country;
use App\Models\SpeedService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccountSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('accounts')->truncate();
        $account = new Account();
        //fix because seed earlier than migration which change GUID to autoincremental
        $account->id = 1;
        $account->name = 'Test';
        $account->save();
        $account = Account::query()->where('name', 'Test')->first();

        $user = User::query()
            ->where('email', 'test@test.com')
            ->first();

        if ($user) {
            $user->account_id = $account->id;
            $user->save();
        }

        DB::table('speed_services')->truncate();
        foreach (SpeedService::SPEED as $item) {
            $service = SpeedService::create(['delivery_speed' => $item]);

            $account->speed_services()->sync([$service->id], false);
        }
    }
}
