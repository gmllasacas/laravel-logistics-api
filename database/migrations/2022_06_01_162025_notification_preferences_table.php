<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NotificationPreferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('account_id')->unsigned()->index();
                $table->boolean('customer_email')->default(0);
                $table->boolean('customer_sms')->default(0);
                $table->boolean('customer_voice')->default(0);
                $table->boolean('customer_account')->default(0);
                $table->boolean('customer_marketing')->default(0);
                $table->boolean('consignee_email')->default(0);
                $table->boolean('consignee_sms')->default(0);
                $table->boolean('consignee_voice')->default(0);
                $table->timestamps();
            });

            Schema::table('notification_preferences', function (Blueprint $table) {
                $table->foreign('account_id')->references('id')->on('accounts')->cascadeOnDelete();
            });

            $items = \App\Models\Account::all();
            foreach ($items as $item) {
                //set default values for existing accounts
                $settings = \App\Models\NotificationPreference::firstOrNew(['account_id' => $item->id]);
                $settings->customer_email = 1;
                $settings->customer_sms = 1;
                $settings->consignee_email = 1;
                $settings->consignee_sms = 1;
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
        Schema::table('notification_preferences', function (Blueprint $table) {
            $table->dropForeign('notification_preferences_account_id_foreign');
        });

        Schema::dropIfExists('notification_preferences');
    }
}
