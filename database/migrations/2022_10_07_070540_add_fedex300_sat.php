<?php

use App\Models\OpenHour;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFedex300Sat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $store = \App\Models\Store::query()->where('store_id', 'FedEx_300')->first();

        $hours = OpenHour::firstOrNew(['store_id' => $store->id, 'day_of_week' => 'Sat']);
        $hours->start_time = '12:00:00';
        $hours->end_time = '20:00:00';
        $hours->save();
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
