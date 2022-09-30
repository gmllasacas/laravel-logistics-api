<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryContactFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'pick_up_phone_number')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('pick_up_phone_number')
                    ->nullable()
                    ->after('dropoff_address_id');
            });
        }

        if (!Schema::hasColumn('deliveries', 'consignee_phone_number')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('consignee_phone_number')
                    ->nullable()
                    ->after('pick_up_phone_number');
            });
        }

        if (Schema::hasColumn('deliveries', 'customer_email')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->renameColumn('customer_email', 'consignee_email');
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
        if (Schema::hasColumn('deliveries', 'pick_up_phone_number')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('pick_up_phone_number');
            });
        }

        if (Schema::hasColumn('deliveries', 'consignee_phone_number')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('consignee_phone_number');
            });
        }

        if (Schema::hasColumn('deliveries', 'consignee_email')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->renameColumn('consignee_email', 'customer_email');
            });
        }
    }
}
