<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoreContactsRemoveCascadeDelete extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_contacts', function (Blueprint $table) {
            $table->dropForeign('store_contacts_store_id_foreign');
        });
        Schema::table('store_contacts', function (Blueprint $table) {
            $table->foreign('store_id')->references('id')->on('stores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_contacts', function (Blueprint $table) {
            $table->dropForeign('store_contacts_store_id_foreign');
        });
        Schema::table('store_contacts', function (Blueprint $table) {
            $table->foreign('store_id')->references('id')->on('stores')->cascadeOnDelete();
        });
    }
}
