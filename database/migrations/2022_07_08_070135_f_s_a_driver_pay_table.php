<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FSADriverPayTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('fsa_driver_pays')) {
            Schema::create('fsa_driver_pays', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('driver_pay_input_id')->unsigned()->nullable();
                $table->bigInteger('package_id')->unsigned()->nullable();
                $table->string('fsa');
                $table->decimal('fsaprice')->default(0);
                $table->integer('no_of_packages');
                $table->decimal('total_pay')->default(0);
                $table->string('status')->nullable();
                $table->timestamps();
            });

            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->foreign('driver_pay_input_id')->references('id')->on('driver_pay_inputs');
            });

            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->foreign('package_id')->references('id')->on('packages');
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
        Schema::table('fsa_driver_pays', function (Blueprint $table) {
            $table->dropForeign('fsa_driver_pays_driver_pay_input_id_foreign');
        });

        Schema::table('fsa_driver_pays', function (Blueprint $table) {
            $table->dropForeign('fsa_driver_pays_package_id_foreign');
        });

        Schema::dropIfExists('fsa_driver_pays');
    }
}
