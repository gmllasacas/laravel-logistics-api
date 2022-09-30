<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ScheduledDateField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'scheduled_date')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->date('scheduled_date')
                    ->nullable()
                    ->after('speed_service');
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
        if (Schema::hasColumn('deliveries', 'scheduled_date')) {
            Schema::table('deliveries', function($table) {
                $table->dropColumn('scheduled_date');
            });
        }
    }
}
