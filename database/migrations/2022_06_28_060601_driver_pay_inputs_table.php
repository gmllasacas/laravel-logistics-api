<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DriverPayInputsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('driver_pay_inputs')) {
            Schema::create('driver_pay_inputs', function (Blueprint $table) {
                $table->id();
                $table->string('driver_id')->index();
                $table->string('driver_name')->nullable();
                $table->string('route_id');
                $table->string('market');
                $table->string('vehicle_type');
                $table->string('area_type')->nullable();
                $table->float('distance')->nullable();
                $table->smallInteger('travel_time')->nullable();
                $table->smallInteger('wait_time')->nullable();
                $table->json('route_json');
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
        Schema::dropIfExists('driver_pay_inputs');
    }
}
