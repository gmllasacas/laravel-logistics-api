<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ForeignKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->bigInteger('province_state_id')->unsigned()->change();
        });
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreign('province_state_id')->references('id')->on('province_states');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->bigInteger('country_id')->unsigned()->change();
        });
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreign('country_id')->references('id')->on('countries');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->bigInteger('address_id')->unsigned()->change();
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->bigInteger('pickup_address_id')->unsigned()->change();
        });
        Schema::table('deliveries', function (Blueprint $table) {
            $table->foreign('pickup_address_id')->references('id')->on('addresses');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->bigInteger('dropoff_address_id')->unsigned()->change();
        });
        Schema::table('deliveries', function (Blueprint $table) {
            $table->foreign('dropoff_address_id')->references('id')->on('addresses');
        });

        Schema::table('package_samples', function (Blueprint $table) {
            $table->bigInteger('customer_id')->unsigned()->change();
        });
        Schema::table('package_samples', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
        });

        Schema::table('province_states', function (Blueprint $table) {
            $table->bigInteger('country_id')->unsigned()->change();
        });
        Schema::table('province_states', function (Blueprint $table) {
            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });

        Schema::table('service_subscriptions', function (Blueprint $table) {
            $table->bigInteger('speed_service_id')->unsigned()->change();
        });
        Schema::table('service_subscriptions', function (Blueprint $table) {
            $table->index('speed_service_id');
        });
        Schema::table('service_subscriptions', function (Blueprint $table) {
            $table->foreign('speed_service_id')->references('id')->on('speed_services')->cascadeOnDelete();
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->bigInteger('customer_id')->unsigned()->change();
        });
        Schema::table('stores', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->bigInteger('address_id')->unsigned()->change();
        });
        Schema::table('stores', function (Blueprint $table) {
            $table->foreign('address_id')->references('id')->on('addresses');
        });

        Schema::table('store_contacts', function (Blueprint $table) {
            $table->bigInteger('store_id')->unsigned()->change();
        });
        Schema::table('store_contacts', function (Blueprint $table) {
            $table->foreign('store_id')->references('id')->on('stores')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign('addresses_province_state_id_foreign');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign('addresses_country_id_foreign');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign('customers_address_id_foreign');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign('deliveries_pickup_address_id_foreign');
        });

        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign('deliveries_dropoff_address_id_foreign');
        });

        Schema::table('package_samples', function (Blueprint $table) {
            $table->dropForeign('package_samples_customer_id_foreign');
        });

        Schema::table('province_states', function (Blueprint $table) {
            $table->dropForeign('province_states_country_id_foreign');
        });

        Schema::table('service_subscriptions', function (Blueprint $table) {
            $table->dropForeign('service_subscriptions_speed_service_id_foreign');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropForeign('stores_customer_id_foreign');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropForeign('stores_address_id_foreign');
        });

        Schema::table('store_contacts', function (Blueprint $table) {
            $table->dropForeign('store_contacts_store_id_foreign');
        });
    }
}
