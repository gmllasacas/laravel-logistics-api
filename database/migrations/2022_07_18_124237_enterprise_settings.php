<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnterpriseSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('enterprise_settings')) {
            Schema::create('enterprise_settings', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('customer_id')->unsigned()->index();
                $table->smallInteger('no_of_reattempts')->default(0);
                $table->boolean('same_day_reattempts')->default(0);
                $table->boolean('next_day_reattempts')->default(0);
                $table->smallInteger('reattempts_interval')->default(0);
                $table->boolean('esign')->default(0);
                $table->timestamps();
            });

            Schema::table('enterprise_settings', function (Blueprint $table) {
                $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            });

            $items = \App\Models\Customer::all();
            foreach ($items as $item) {
                //set default values for existing accounts
                $settings = \App\Models\EnterpriseSettings::firstOrNew(['customer_id' => $item->id]);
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
        Schema::table('enterprise_settings', function (Blueprint $table) {
            $table->dropForeign('enterprise_settings_customer_id_foreign');
        });

        Schema::dropIfExists('enterprise_settings');
    }
}
