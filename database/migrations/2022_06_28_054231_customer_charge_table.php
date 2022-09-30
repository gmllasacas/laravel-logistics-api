<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CustomerChargeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('customer_charges')) {
            Schema::create('customer_charges', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('package_id')->unsigned()->index();
                //decimal for proper money format with 2 numbers after dot, like 15.75
                $table->decimal('base_cost')->default(0);
                $table->decimal('order_base_cost')->default(0);
                $table->decimal('margin')->default(0);
                $table->decimal('base_volume_discount')->default(0);
                $table->decimal('fuel_sub_charge')->default(0);
                $table->decimal('carbon_sub_charge')->default(0);
                $table->decimal('total_base_price')->default(0);
                $table->decimal('delivery_option_price')->default(0);
                $table->string('charge_status')->index()->nullable();
                $table->json('json_data')->nullable();
                $table->timestamps();
            });

            Schema::table('customer_charges', function (Blueprint $table) {
                $table->foreign('package_id')->references('id')->on('packages')->cascadeOnDelete();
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

        Schema::table('customer_charges', function (Blueprint $table) {
            $table->dropForeign('customer_charges_package_id_foreign');
        });

        Schema::dropIfExists('customer_charges');
    }
}
