<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ConsolidatedCutOffField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('service_subscriptions', 'consolidated_cut_off')) {
            Schema::table('service_subscriptions', function (Blueprint $table) {
                $table->time('consolidated_cut_off')
                    ->nullable()
                    ->after('speed_service_id');
            });

            //Set default values for existing accounts except local and CI pipeline
            if (env('APP_ENV') != 'local') {
                \App\Models\ServiceSubscription::query()
                    ->leftJoin('speed_services as ss', 'ss.id', '=', 'service_subscriptions.speed_service_id')
                    ->where('ss.delivery_speed', \App\Models\SpeedService::SPEED['NEXT_DAY'])
                    ->update(['service_subscriptions.consolidated_cut_off' => '23:00']);

                \App\Models\ServiceSubscription::query()
                    ->leftJoin('speed_services as ss', 'ss.id', '=', 'service_subscriptions.speed_service_id')
                    ->where('ss.delivery_speed', \App\Models\SpeedService::SPEED['SAME_DAY'])
                    ->update(['service_subscriptions.consolidated_cut_off' => '16:00']);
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
        if (Schema::hasColumn('service_subscriptions', 'consolidated_cut_off')) {
            Schema::table('service_subscriptions', function($table) {
                $table->dropColumn('consolidated_cut_off');
            });
        }
    }
}
