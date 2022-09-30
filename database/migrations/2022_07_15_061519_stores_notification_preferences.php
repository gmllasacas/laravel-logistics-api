<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoresNotificationPreferences extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('store_contacts', 'email_enabled')) {
            Schema::table('store_contacts', function (Blueprint $table) {
                $table->boolean('email_enabled')
                    ->default(0);
            });
        }

        if (!Schema::hasColumn('store_contacts', 'sms_enabled')) {
            Schema::table('store_contacts', function (Blueprint $table) {
                $table->boolean('sms_enabled')
                    ->default(0);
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
        if (Schema::hasColumn('store_contacts', 'email_enabled')) {
            Schema::table('store_contacts', function($table) {
                $table->dropColumn('email_enabled');
            });
        }

        if (Schema::hasColumn('store_contacts', 'sms_enabled')) {
            Schema::table('store_contacts', function($table) {
                $table->dropColumn('sms_enabled');
            });
        }
    }
}
