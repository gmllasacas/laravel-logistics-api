<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PickupStoreHours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('open_hours', 'pickup_start')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->time('pickup_start')
                    ->nullable()
                    ->after('end_time');
            });
        }

        if (!Schema::hasColumn('open_hours', 'pickup_end')) {
            Schema::table('open_hours', function (Blueprint $table) {
                $table->time('pickup_end')
                    ->nullable()
                    ->after('pickup_start');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('open_hours', 'pickup_start')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('pickup_start');
            });
        }

        if (Schema::hasColumn('open_hours', 'pickup_end')) {
            Schema::table('open_hours', function($table) {
                $table->dropColumn('pickup_end');
            });
        }
    }
}
