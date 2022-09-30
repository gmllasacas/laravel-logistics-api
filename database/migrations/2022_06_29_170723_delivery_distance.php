<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryDistance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'distance')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->integer('distance')
                    ->nullable()
                    ->after('dropoff_address_id');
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
        if (Schema::hasColumn('deliveries', 'distance')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('distance');
            });
        }
    }
}
