<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPackageStatusesIndexe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('package_statuses', function (Blueprint $table) {
            $table->index('delivery_status_codes');
        });

        Schema::table('package_statuses', function (Blueprint $table) {
            $table->index('delivery_status_received_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('package_statuses', function (Blueprint $table) {
            $table->dropIndex('package_statuses_delivery_status_codes_index');
        });

        Schema::table('package_statuses', function (Blueprint $table) {
            $table->dropIndex('package_statuses_delivery_status_received_at_index');
        });
    }
}
