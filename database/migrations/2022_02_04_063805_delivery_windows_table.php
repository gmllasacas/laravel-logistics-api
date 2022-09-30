<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryWindowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('deliveries', 'delivery_window_start_time')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('delivery_window_start_time');
            });
        }

        if (Schema::hasColumn('deliveries', 'delivery_window_end_time')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('delivery_window_end_time');
            });
        }

        if (!Schema::hasColumn('deliveries', 'customer_email')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('customer_email', 500)
                    ->nullable()
                    ->after('dropoff_address_id');
            });
        }

        if (!Schema::hasTable('delivery_windows')) {
            Schema::create('delivery_windows', function (Blueprint $table) {
                $table->id();
                $table->uuid('delivery_id')->index();
                $table->dateTime('start_datetime')->nullable();
                $table->dateTime('end_datetime')->nullable();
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
        if (!Schema::hasColumn('deliveries', 'delivery_window_start_time')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->dateTime('delivery_window_start_time')
                    ->nullable()
                    ->after('account_id');
            });
        }

        if (!Schema::hasColumn('deliveries', 'delivery_window_end_time')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->dateTime('delivery_window_end_time')
                    ->nullable()
                    ->after('delivery_window_start_time');
            });
        }

        if (Schema::hasColumn('deliveries', 'customer_email')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('customer_email');
            });
        }

        Schema::dropIfExists('delivery_windows');
    }
}
