<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryForeignKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'contacts',
            'delivery_statuses',
            'delivery_windows',
            'packages',
            'proof_of_deliveries'
        ];

        foreach ($tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->bigInteger('delivery_id')->unsigned()->change();
            });

            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->foreign('delivery_id')->references('id')->on('deliveries')->cascadeOnDelete();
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
        $tables = [
            'contacts',
            'delivery_statuses',
            'delivery_windows',
            'packages',
            'proof_of_deliveries'
        ];

        foreach ($tables as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropForeign($name.'_delivery_id_foreign');
            });
        }
    }
}
