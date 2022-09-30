<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class CustomerTableUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('customers', 'code')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('code')
                    ->nullable()
                    ->after('name');
            });
        }

        if (env('APP_ENV') != 'production') {
            Artisan::call('db:seed', [
                '--class' => 'CustomerSeed',
                '--force' => true
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('customers', 'code')) {
            Schema::table('customers', function($table) {
                $table->dropColumn('code');
            });
        }
    }
}
