<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeOpenHoursFedex300 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $store = \App\Models\Store::query()->where('store_id', 'FedEx_300')->first();

        \App\Models\OpenHour::query()
            ->where('store_id', $store->id)
            ->update(['start_time' => '09:00:00']);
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
