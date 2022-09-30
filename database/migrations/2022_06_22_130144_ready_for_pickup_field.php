<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReadyForPickupField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'ready_for_pickup')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->boolean('ready_for_pickup')
                    ->nullable()
                    ->after('last_status');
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
        if (Schema::hasColumn('deliveries', 'ready_for_pickup')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('ready_for_pickup');
            });
        }
    }
}
