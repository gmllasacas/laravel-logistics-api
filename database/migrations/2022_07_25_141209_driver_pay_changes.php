<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DriverPayChanges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('driver_pay_inputs', 'status')) {
            Schema::table('driver_pay_inputs', function (Blueprint $table) {
                $table->string('status')
                    ->nullable()
                    ->after('wait_time');
            });
        }

        $inputs = \App\Models\DriverPayInputs::all();
        foreach ($inputs as $input) {
            $pays = \App\Models\FSADriverPay::query()->where('driver_pay_input_id', $input->id)->get();

            foreach ($pays as $pay) {
                $input->status = $pay->status;
                $input->save();
            }
        }

        if (Schema::hasColumn('fsa_driver_pays', 'status')) {
            Schema::table('fsa_driver_pays', function($table) {
                $table->dropColumn('status');
            });
        }

        if (!Schema::hasColumn('fsa_driver_pays', 'delivery_id')) {
            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->bigInteger('delivery_id')
                    ->nullable()
                    ->unsigned()
                    ->after('driver_pay_input_id');
            });

            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->foreign('delivery_id')->references('id')->on('deliveries');
            });

            $pays = \App\Models\FSADriverPay::all();
            foreach ($pays as $pay) {
                $package = \App\Models\Package::find($pay->package_id);
                $pay->delivery_id = $package->delivery_id;
                $pay->save();
            }
        }

        Schema::table('fsa_driver_pays', function (Blueprint $table) {
            $table->dropForeign('fsa_driver_pays_package_id_foreign');
        });

        if (Schema::hasColumn('fsa_driver_pays', 'package_id')) {
            Schema::table('fsa_driver_pays', function($table) {
                $table->dropColumn('package_id');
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
        if (Schema::hasColumn('driver_pay_inputs', 'status')) {
            Schema::table('driver_pay_inputs', function($table) {
                $table->dropColumn('status');
            });
        }

        if (!Schema::hasColumn('fsa_driver_pays', 'status')) {
            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->string('status')
                    ->nullable()
                    ->after('total_pay');
            });
        }

        Schema::table('fsa_driver_pays', function (Blueprint $table) {
            $table->dropForeign('fsa_driver_pays_delivery_id_foreign');
        });

        if (Schema::hasColumn('fsa_driver_pays', 'delivery_id')) {
            Schema::table('fsa_driver_pays', function($table) {
                $table->dropColumn('delivery_id');
            });
        }

        if (!Schema::hasColumn('fsa_driver_pays', 'package_id')) {
            Schema::table('fsa_driver_pays', function (Blueprint $table) {
                $table->bigInteger('package_id')
                    ->nullable()
                    ->unsigned()
                    ->after('driver_pay_input_id');
            });
        }

        Schema::table('fsa_driver_pays', function (Blueprint $table) {
            $table->foreign('package_id')->references('id')->on('packages');
        });
    }
}
