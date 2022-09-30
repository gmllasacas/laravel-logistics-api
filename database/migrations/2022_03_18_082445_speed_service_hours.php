<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SpeedServiceHours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('speed_services', 'hours')) {
            Schema::table('speed_services', function (Blueprint $table) {
                $table->integer('hours')
                    ->nullable()
                    ->after('delivery_speed');
            });
        }

        $data = [
            \App\Models\SpeedService::SPEED['EXPRESS'] => 3,
            \App\Models\SpeedService::SPEED['SAME_DAY'] => 12,
            \App\Models\SpeedService::SPEED['NEXT_DAY'] => 48,
            \App\Models\SpeedService::SPEED['TWO_DAYS'] => 72,
        ];
        foreach ($data as $service => $hours) {
            $item = \App\Models\SpeedService::firstOrNew(['delivery_speed' => $service]);
            $item->hours = $hours;
            $item->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('speed_services', 'hours')) {
            Schema::table('speed_services', function($table) {
                $table->dropColumn('hours');
            });
        }
    }
}
