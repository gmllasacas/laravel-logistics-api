<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ConsigneeNameFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'consignee_first_name')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('consignee_first_name')
                    ->nullable()
                    ->after('consignee_email');
            });
        }

        if (!Schema::hasColumn('deliveries', 'consignee_last_name')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('consignee_last_name')
                    ->nullable()
                    ->after('consignee_first_name');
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
        if (Schema::hasColumn('deliveries', 'consignee_first_name')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('consignee_first_name');
            });
        }

        if (Schema::hasColumn('deliveries', 'consignee_last_name')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('consignee_last_name');
            });
        }
    }
}
