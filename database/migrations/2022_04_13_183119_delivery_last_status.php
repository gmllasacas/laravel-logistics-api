<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryLastStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'last_status')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('last_status')
                    ->nullable()
                    ->after('special_instructions');
            });
        }

        foreach (\App\Models\Delivery::all() as $item) {
            if ($status = $item->recent_status()) {
                $item->last_status = $status->status_code;
                $item->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('deliveries', 'last_status')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('last_status');
            });
        }
    }
}
