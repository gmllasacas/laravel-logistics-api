<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DriverPayTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('driver_pays')) {
            Schema::create('driver_pays', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('driver_pay_input_id')->unsigned()->nullable();
                $table->decimal('vehicle_running_cost');
                $table->decimal('driver_time_based_cost');
                $table->decimal('vehicle_cost');
                $table->decimal('total_cost');
                $table->string('charge_status')->index();
                $table->json('json_data');
                $table->timestamps();
            });

            Schema::table('driver_pays', function (Blueprint $table) {
                $table->foreign('driver_pay_input_id')->references('id')->on('driver_pay_inputs');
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
        Schema::table('driver_pays', function (Blueprint $table) {
            $table->dropForeign('driver_pays_driver_pay_input_id_foreign');
        });

        Schema::dropIfExists('driver_pays');
    }
}
