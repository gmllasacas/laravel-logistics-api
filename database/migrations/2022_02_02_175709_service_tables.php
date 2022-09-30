<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ServiceTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('speed_services')) {
            Schema::create('speed_services', function (Blueprint $table) {
                $table->id();
                $table->string('delivery_speed')->nullable();
            });
        }

        if (!Schema::hasTable('service_subscriptions')) {
            Schema::create('service_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->uuid('account_id');
                $table->bigInteger('speed_service_id');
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
        Schema::dropIfExists('speed_services');

        Schema::dropIfExists('service_subscriptions');
    }
}
