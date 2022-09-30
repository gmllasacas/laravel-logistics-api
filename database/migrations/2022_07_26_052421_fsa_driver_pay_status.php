<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FsaDriverPayStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('fsa_driver_pays', 'status')) {
            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->string('status')
                    ->nullable()
                    ->after('total_pay');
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
        if (Schema::hasColumn('fsa_driver_pays', 'status')) {
            Schema::table('fsa_driver_pays', function($table) {
                $table->dropColumn('status');
            });
        }
    }
}
