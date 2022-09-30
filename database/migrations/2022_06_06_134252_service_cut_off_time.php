<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ServiceCutOffTime extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('speed_services', 'p2p_cut_off')) {
            Schema::table('speed_services', function (Blueprint $table) {
                $table->time('p2p_cut_off')
                    ->nullable()
                    ->after('hours');
            });

            if (env('APP_ENV') != 'local') {
                //Set Next Day 7PM EST
                \App\Models\SpeedService::query()
                    ->where('delivery_speed', \App\Models\SpeedService::SPEED['NEXT_DAY'])
                    ->update(['p2p_cut_off' => '23:00']);

                //Set Same Day 12PM EST
                \App\Models\SpeedService::query()
                    ->where('delivery_speed', \App\Models\SpeedService::SPEED['SAME_DAY'])
                    ->update(['p2p_cut_off' => '16:00']);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('speed_services', 'p2p_cut_off')) {
            Schema::table('speed_services', function($table) {
                $table->dropColumn('p2p_cut_off');
            });
        }
    }
}
