<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Country;
use App\Models\SpeedService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SpeedServicesSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('speed_services')->truncate();
        foreach (SpeedService::SPEED as $item) {
            SpeedService::create(['delivery_speed' => $item]);
        }
    }
}
