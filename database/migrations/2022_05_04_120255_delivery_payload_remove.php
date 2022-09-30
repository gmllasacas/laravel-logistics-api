<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryPayloadRemove extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('deliveries', 'payload')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('payload');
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
        if (!Schema::hasColumn('deliveries', 'payload')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->json('payload')
                    ->nullable()
                    ->after('last_status');
            });
        }
    }
}
