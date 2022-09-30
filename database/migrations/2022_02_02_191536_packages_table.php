<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('packages')) {
            Schema::create('packages', function (Blueprint $table) {
                $table->id();
                $table->uuid('delivery_id')->index();
                $table->string('description')->nullable();
                $table->string('name')->nullable();
                $table->decimal('value')->default(0);
                $table->string('value_currency')->nullable();
                $table->decimal('weight')->default(0);
                $table->string('weight_uom')->nullable();
                $table->decimal('length')->default(0);
                $table->decimal('height')->default(0);
                $table->decimal('width')->default(0);
                $table->string('dimension_uoms')->nullable();
                $table->string('order_number')->nullable();
                $table->string('tracking_number')->nullable();
                $table->string('label_link')->nullable();
            });
        }

        if (!Schema::hasTable('package_statuses')) {
            Schema::create('package_statuses', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('package_id')->index()->nullable();
                $table->string('delivery_status')->nullable();
                $table->string('delivery_status_codes')->nullable();
                $table->string('delivery_status_description')->nullable();
                $table->dateTime('delivery_status_received_at')->nullable();
                $table->dateTime('last_updated_at')->nullable();
                $table->json('webhook_payload')->nullable();
                $table->json('extra_info')->nullable();
            });
        }

        if (!Schema::hasTable('package_special_instuctions')) {
            Schema::create('package_special_instuctions', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('package_id')->index()->nullable();
                $table->string('instruction')->nullable();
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
        Schema::dropIfExists('packages');

        Schema::dropIfExists('package_statuses');

        Schema::dropIfExists('package_special_instuctions');
    }
}
