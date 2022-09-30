<?php

use App\Models\Account;
use App\Models\SpeedService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePilotAccountSubscription extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $account = Account::query()->where('name', 'Piano Piano')->first();

        if ($account) {
            $speed = SpeedService::query()->where('delivery_speed', SpeedService::SPEED['NEXT_DAY'])->first();
            $account->speed_services()->sync($speed->id, true);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
