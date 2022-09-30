<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemovePackageEsign extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('packages', 'esign')) {
            Schema::table('packages', function($table) {
                $table->dropColumn('esign');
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
        if (!Schema::hasColumn('packages', 'esign')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->boolean('esign')
                    ->default(0)
                    ->after('group');
            });
        }
    }
}
