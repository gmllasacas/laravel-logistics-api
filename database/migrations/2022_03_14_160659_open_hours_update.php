<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class OpenHoursUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('open_hours', 'start_date')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('start_date');
            });
        }

        if (Schema::hasColumn('open_hours', 'end_date')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('end_date');
            });
        }

        if (!Schema::hasColumn('open_hours', 'start_time')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->time('start_time')
                    ->nullable()
                    ->after('store_id');
            });
        }

        if (!Schema::hasColumn('open_hours', 'end_time')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->time('end_time')
                    ->nullable()
                    ->after('start_time');
            });
        }

        if (env('APP_ENV') != 'production') {
            Artisan::call('db:seed', [
                '--class' => 'StoreOpenHoursSeed',
                '--force' => true
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasColumn('open_hours', 'start_date')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->dateTime('start_date')
                    ->nullable()
                    ->after('store_id');
            });
        }

        if (!Schema::hasColumn('open_hours', 'end_date')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->dateTime('end_date')
                    ->nullable()
                    ->after('start_date');
            });
        }

        if (Schema::hasColumn('open_hours', 'start_time')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('start_time');
            });
        }

        if (Schema::hasColumn('open_hours', 'end_time')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('end_time');
            });
        }
    }
}
