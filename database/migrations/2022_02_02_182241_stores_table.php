<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('stores')) {
            Schema::create('stores', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->bigInteger('customer_id')->nullable()->index();
                $table->bigInteger('address_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('open_hours')) {
            Schema::create('open_hours', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('store_id')->index();
                $table->dateTime('start_date')->nullable();
                $table->dateTime('end_date')->nullable();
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
        Schema::dropIfExists('stores');

        Schema::dropIfExists('open_hours');
    }
}
