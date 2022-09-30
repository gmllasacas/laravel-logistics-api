<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CustomerAddress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('customers', 'address_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->bigInteger('address_id')
                    ->nullable()
                    ->index()
                    ->after('account_id');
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
        if (Schema::hasColumn('customers', 'address_id')) {
            Schema::table('customers', function($table) {
                $table->dropColumn('address_id');
            });
        }
    }
}
