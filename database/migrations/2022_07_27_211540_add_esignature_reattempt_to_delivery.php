<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEsignatureReattemptToDelivery extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'reattempt_count')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->integer('reattempt_count')
                    ->nullable()
                    ->default(0)
                    ->after('ready_for_pickup');
            });
        }
        if (!Schema::hasColumn('deliveries', 'esignature')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->boolean('esignature')
                    ->nullable()
                    ->default(0)
                    ->after('reattempt_count');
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
        if (Schema::hasColumn('deliveries', 'reattempt_count')) {
            Schema::table('deliveries', function ($table) {
                $table->dropColumn('reattempt_count');
            });
        }
        if (Schema::hasColumn('deliveries', 'esignature')) {
            Schema::table('deliveries', function ($table) {
                $table->dropColumn('esignature');
            });
        }
    }
}
