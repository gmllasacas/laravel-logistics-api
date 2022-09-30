<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class StoreIdField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('stores', 'store_id')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->string('store_id')
                    ->nullable()
                    ->after('name');
            });
        }

        if (env('APP_ENV') != 'production') {
            Artisan::call('db:seed', [
                '--class' => 'StoreSeed',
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
        if (Schema::hasColumn('stores', 'store_id')) {
            Schema::table('stores', function($table) {
                $table->dropColumn('store_id');
            });
        }
    }
}
