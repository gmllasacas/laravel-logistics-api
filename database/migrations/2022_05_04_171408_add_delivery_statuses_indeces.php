<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryStatusesIndeces extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->index('status_code');
        });

        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->index(['delivery_id', 'status_code']);
        });

        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->dropIndex('delivery_statuses_status_code_index');
        });

        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->dropIndex('delivery_statuses_delivery_id_status_code_index');
        });

        Schema::table('delivery_statuses', function (Blueprint $table) {
            $table->dropIndex('delivery_statuses_created_at_index');
        });
    }
}
