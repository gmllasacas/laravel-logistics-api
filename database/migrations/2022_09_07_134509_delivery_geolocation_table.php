<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryGeolocationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('delivery_geolocations')) {
            Schema::create('delivery_geolocations', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('delivery_id')->unsigned()->index();
                $table->string('pickup_address')->index()->nullable();
                $table->string('pickup_lat')->nullable();
                $table->string('pickup_long')->nullable();
                $table->string('delivery_address')->index()->nullable();
                $table->string('delivery_lat')->nullable();
                $table->string('delivery_long')->nullable();
                $table->string('error_code')->nullable();
                $table->string('error_message')->nullable();
                $table->json('json_data')->nullable();
                $table->timestamps();
            });

            Schema::table('delivery_geolocations', function (Blueprint $table) {
                $table->foreign('delivery_id')->references('id')->on('deliveries')->cascadeOnDelete();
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
        Schema::table('delivery_geolocations', function (Blueprint $table) {
            $table->dropForeign('delivery_geolocations_delivery_id_foreign');
        });

        Schema::dropIfExists('delivery_geolocations');
    }
}
