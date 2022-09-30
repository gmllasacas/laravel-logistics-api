<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OpenHoursDayOfWeek extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('open_hours', 'day_of_week')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->string('day_of_week', 20)
                    ->nullable()
                    ->after('end_time');
            });

            $items = \App\Models\OpenHour::all();
            foreach ($items as $item) {
                $item->day_of_week = 'Mon';
                $item->save();

                $days = ['Tue', 'Wed', 'Thu', 'Fri'];

                foreach ($days as $day) {
                    $open = new \App\Models\OpenHour();
                    $open->store_id = $item->store_id;
                    $open->start_time = $item->start_time;
                    $open->end_time = $item->end_time;
                    $open->day_of_week = $day;
                    $open->save();
                }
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
        if (Schema::hasColumn('open_hours', 'day_of_week')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('day_of_week');
            });
        }
    }
}
