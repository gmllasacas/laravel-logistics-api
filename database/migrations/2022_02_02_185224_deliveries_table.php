<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('deliveries')) {
            Schema::create('deliveries', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('account_id')->index()->nullable();
                $table->dateTime('delivery_window_start_time')->nullable();
                $table->dateTime('delivery_window_end_time')->nullable();
                $table->bigInteger('pickup_address_id')->index()->nullable();
                $table->bigInteger('dropoff_address_id')->index()->nullable();
                $table->string('speed_service')->nullable();
                $table->string('special_instructions')->nullable();
                $table->json('payload')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('deliveries');
    }
}
