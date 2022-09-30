<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryStatusTimes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('delivery_statuses', 'status_received_at')) {
            Schema::table('delivery_statuses', function (Blueprint $table) {
                $table->dateTime('status_received_at')
                    ->nullable()
                    ->after('status_code');
            });
        }

        if (!Schema::hasColumn('delivery_statuses', 'last_updated_at')) {
            Schema::table('delivery_statuses', function (Blueprint $table) {
                $table->dateTime('last_updated_at')
                    ->nullable()
                    ->after('status_received_at');
            });
        }

        $items = \App\Models\DeliveryStatus::all();
        foreach ($items as $item) {
            $item->status_received_at = $item->created_at;
            $item->last_updated_at = $item->created_at;
            $item->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('delivery_statuses', 'status_received_at')) {
            Schema::table('delivery_statuses', function($table) {
                $table->dropColumn('status_received_at');
            });
        }

        if (Schema::hasColumn('delivery_statuses', 'last_updated_at')) {
            Schema::table('delivery_statuses', function($table) {
                $table->dropColumn('last_updated_at');
            });
        }
    }
}
