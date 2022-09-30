<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixOpenStoreHoursForPilot extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \App\Models\OpenHour::query()
            ->leftJoin('stores as s', 's.id', 'open_hours.store_id')
            ->where('s.store_id', 'PP01')
            ->update(['end_time' => '20:00:00']);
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
