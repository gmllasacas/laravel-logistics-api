<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoresUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('stores', 'type')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->string('type')
                    ->after('id');
            });
        }

        $stores = \App\Models\Store::query()
            ->update(['type' => \App\Models\Store::TYPE['pickup']]);

        if (!Schema::hasTable('store_contacts')) {
            Schema::create('store_contacts', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('store_id')->index();
                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone_number')->nullable();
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
        if (Schema::hasColumn('stores', 'type')) {
            Schema::table('stores', function($table) {
                $table->dropColumn('type');
            });
        }

        Schema::dropIfExists('store_contacts');
    }
}
