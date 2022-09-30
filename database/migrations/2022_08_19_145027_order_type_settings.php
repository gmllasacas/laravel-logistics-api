<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderTypeSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('order_type_settings')) {
            Schema::create('order_type_settings', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('customer_id')->unsigned()->index();
                $table->string('type')->nullable();
                $table->timestamps();
            });

            Schema::table('order_type_settings', function (Blueprint $table) {
                $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            });

            $items = \App\Models\Customer::all();
            foreach ($items as $item) {
                //set default values for existing accounts
                $settings = \App\Models\OrderTypeSettings::firstOrNew(['customer_id' => $item->id]);
                $settings->type = 'PP';
                $settings->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_type_settings', function (Blueprint $table) {
            $table->dropForeign('order_type_settings_customer_id_foreign');
        });

        Schema::dropIfExists('order_type_settings');
    }
}
