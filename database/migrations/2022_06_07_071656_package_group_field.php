<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageGroupField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('packages', 'group')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->string('group', 20)
                    ->nullable()
                    ->after('tracking_number');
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
        if (Schema::hasColumn('packages', 'group')) {
            Schema::table('packages', function($table) {
                $table->dropColumn('group');
            });
        }
    }
}
