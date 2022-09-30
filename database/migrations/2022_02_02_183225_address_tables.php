<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddressTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable();
                $table->string('name')->nullable();
            });
        }

        if (!Schema::hasTable('province_states')) {
            Schema::create('province_states', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable();
                $table->string('name')->nullable();
                $table->bigInteger('country_id')->index()->nullable();
            });
        }

        if (!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();
                $table->string('type')->nullable();
                $table->string('name')->nullable();
                $table->string('line1')->nullable();
                $table->string('line2')->nullable();
                $table->string('unit_number')->nullable();
                $table->string('buzzer_code')->nullable();
                $table->string('location')->nullable();
                $table->string('landmark')->nullable();
                $table->string('address_type')->nullable();
                $table->string('city')->nullable();
                $table->string('postal_code')->nullable();
                $table->bigInteger('province_state_id')->index()->nullable();
                $table->bigInteger('country_id')->index()->nullable();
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
        Schema::dropIfExists('countries');

        Schema::dropIfExists('province_states');

        Schema::dropIfExists('addresses');
    }
}
