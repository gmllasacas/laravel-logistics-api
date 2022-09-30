<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddressStoreId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('addresses', 'store_id')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->bigInteger('store_id')
                    ->nullable()
                    ->unsigned()
                    ->after('country_id');
            });

            Schema::table('addresses', function (Blueprint $table) {
                $table->foreign('store_id')->references('id')->on('stores');
            });

            //set store_id for existing stores to avoid problem with old records
            $stores = \App\Models\Store::all();
            foreach ($stores as $store) {
                $address = $store->address;
                $address->store_id = $store->id;
                $address->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign('addresses_store_id_foreign');
        });

        if (Schema::hasColumn('addresses', 'store_id')) {
            Schema::table('addresses', function($table) {
                $table->dropColumn('store_id');
            });
        }
    }
}
