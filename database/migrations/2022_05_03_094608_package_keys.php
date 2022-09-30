<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'package_labels',
            'package_special_instuctions',
            'package_statuses',
        ];

        foreach ($tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->bigInteger('package_id')->unsigned()->change();
            });

            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->foreign('package_id')->references('id')->on('packages')->cascadeOnDelete();
            });
        }

        Schema::table('packages', function (Blueprint $table) {
            $table->index('tracking_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'package_labels',
            'package_special_instuctions',
            'package_statuses',
        ];

        foreach ($tables as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropForeign($name.'_package_id_foreign');
            });
        }

        Schema::table('packages', function (Blueprint $table) {
            $table->dropIndex('packages_tracking_number_index');
        });
    }
}
