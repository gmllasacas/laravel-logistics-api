<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveRedundantAddressType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('addresses', 'address_type')) {
            Schema::table('addresses', function($table) {
                $table->dropColumn('address_type');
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
        if (!Schema::hasColumn('addresses', 'address_type')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->string('address_type')
                    ->nullable()
                    ->after('landmark');
            });
        }
    }
}
