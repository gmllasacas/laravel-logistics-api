<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryStatusTimestamps extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('delivery_statuses', 'created_at')) {
            Schema::table('delivery_statuses', function (Blueprint $table) {
                $table->timestamps();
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
        if (Schema::hasColumn('delivery_statuses', 'created_at')) {
            Schema::table('delivery_statuses', function($table) {
                $table->dropColumn('created_at');
            });
        }

        if (Schema::hasColumn('delivery_statuses', 'updated_at')) {
            Schema::table('delivery_statuses', function($table) {
                $table->dropColumn('updated_at');
            });
        }
    }
}
