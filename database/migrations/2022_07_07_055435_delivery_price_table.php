<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryPriceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('delivery_prices')) {
            Schema::create('delivery_prices', function (Blueprint $table) {
                $table->id();
                $table->string('route_id')->nullable()->index();
                $table->bigInteger('delivery_id')->unsigned()->index();
                $table->decimal('esign_cost')->default(0);
                $table->smallInteger('attempt_no')->default(1);
                $table->decimal('attempt_cost')->default(0);
                $table->decimal('total_cost')->default(0);
                $table->json('json_data')->nullable();
                $table->timestamps();
            });

            Schema::table('delivery_prices', function (Blueprint $table) {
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
        Schema::table('delivery_prices', function (Blueprint $table) {
            $table->dropForeign('delivery_prices_delivery_id_foreign');
        });

        Schema::dropIfExists('delivery_prices');
    }
}
