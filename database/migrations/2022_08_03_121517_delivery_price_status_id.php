<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryPriceStatusId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('delivery_prices', 'delivery_status')) {
            Schema::table('delivery_prices', function($table) {
                $table->dropColumn('delivery_status');
            });
        }

        if (!Schema::hasColumn('delivery_prices', 'delivery_status_id')) {
            Schema::table('delivery_prices', function (Blueprint $table) {
                $table->bigInteger('delivery_status_id')
                    ->nullable()
                    ->unsigned()
                    ->after('delivery_id');
            });

            Schema::table('delivery_prices', function (Blueprint $table) {
                $table->foreign('delivery_status_id')->references('id')->on('delivery_statuses');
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
        if (!Schema::hasColumn('delivery_prices', 'delivery_status')) {
            Schema::table('delivery_prices', function (Blueprint $table) {
                $table->string('delivery_status')
                    ->nullable()
                    ->after('delivery_id');
            });
        }

        Schema::table('delivery_prices', function (Blueprint $table) {
            $table->dropForeign('delivery_prices_delivery_status_id_foreign');
        });

        if (Schema::hasColumn('delivery_prices', 'delivery_status_id')) {
            Schema::table('delivery_prices', function($table) {
                $table->dropColumn('delivery_status_id');
            });
        }
    }
}
