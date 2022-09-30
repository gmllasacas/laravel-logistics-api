<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryIdField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'delivery_id')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('delivery_id')
                    ->after('id');
            });
        }

        if (!Schema::hasColumn('deliveries', 'type')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('type')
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
        if (Schema::hasColumn('deliveries', 'delivery_id')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('delivery_id');
            });
        }

        if (Schema::hasColumn('deliveries', 'type')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('type');
            });
        }
    }
}
