<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FsaDriverPayAttempted extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('fsa_driver_pays', 'attempted')) {
            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->boolean('attempted')
                    ->default(1)
                    ->after('status');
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
        if (Schema::hasColumn('fsa_driver_pays', 'attempted')) {
            Schema::table('fsa_driver_pays', function($table) {
                $table->dropColumn('attempted');
            });
        }
    }
}
