<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TestAccountSubscptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $speeds = \App\Models\SpeedService::all();
        $accounts = \App\Models\Account::all();

        $tmp = [];
        foreach ($speeds as $speed) {
            $tmp[] = $speed->id;
        }

        foreach ($accounts as $account) {
            $account->speed_services()->sync($tmp);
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
