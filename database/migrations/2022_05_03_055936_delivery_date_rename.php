<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryDateRename extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('deliveries', 'scheduled_date')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->renameColumn('scheduled_date', 'delivery_date');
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
        if (Schema::hasColumn('deliveries', 'delivery_date')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->renameColumn('delivery_date', 'scheduled_date');
            });
        }
    }
}
