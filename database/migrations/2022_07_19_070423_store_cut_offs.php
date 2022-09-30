<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoreCutOffs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('stores', 'cut_off')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->time('cut_off')
                    ->nullable()
                    ->after('store_id');
            });
        }

        if (!Schema::hasColumn('stores', 'loading_time')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->smallInteger('loading_time')
                    ->nullable()
                    ->after('cut_off');
            });
        }

        if (!Schema::hasColumn('stores', 'max_vehicles')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->smallInteger('max_vehicles')
                    ->nullable()
                    ->after('loading_time');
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
        if (Schema::hasColumn('stores', 'cut_off')) {
            Schema::table('stores', function($table) {
                $table->dropColumn('cut_off');
            });
        }

        if (Schema::hasColumn('stores', 'loading_time')) {
            Schema::table('stores', function($table) {
                $table->dropColumn('loading_time');
            });
        }

        if (Schema::hasColumn('stores', 'max_vehicles')) {
            Schema::table('stores', function($table) {
                $table->dropColumn('max_vehicles');
            });
        }
    }
}
