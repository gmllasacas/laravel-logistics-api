<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnterpriseSettingsReadyForPickup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('enterprise_settings', 'auto_ready_for_pickup')) {
            Schema::table('enterprise_settings', function (Blueprint $table) {
                $table->boolean('auto_ready_for_pickup')
                    ->default(0)
                    ->after('esign');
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
        if (Schema::hasColumn('enterprise_settings', 'auto_ready_for_pickup')) {
            Schema::table('enterprise_settings', function($table) {
                $table->dropColumn('auto_ready_for_pickup');
            });
        }
    }
}
