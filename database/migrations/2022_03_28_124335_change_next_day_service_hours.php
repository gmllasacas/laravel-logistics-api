<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNextDayServiceHours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \App\Models\SpeedService::query()
            ->where('delivery_speed', \App\Models\SpeedService::SPEED['NEXT_DAY'])
            ->update(['hours' => 24]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \App\Models\SpeedService::query()
            ->where('delivery_speed', \App\Models\SpeedService::SPEED['NEXT_DAY'])
            ->update(['hours' => 48]);
    }
}
