<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryPriceStatusField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('delivery_prices', 'delivery_status')) {
            Schema::table('delivery_prices', function (Blueprint $table) {
                $table->string('delivery_status')
                    ->nullable()
                    ->after('delivery_id');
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
        if (Schema::hasColumn('delivery_prices', 'delivery_status')) {
            Schema::table('delivery_prices', function($table) {
                $table->dropColumn('delivery_status');
            });
        }
    }
}
