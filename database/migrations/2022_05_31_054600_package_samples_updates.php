<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageSamplesUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('package_samples', 'description')) {
            Schema::table('package_samples', function (Blueprint $table) {
                $table->string('description')
                    ->nullable()
                    ->after('name');
            });
        }

        if (!Schema::hasTable('package_sample_special_instuctions')) {
            Schema::create('package_sample_special_instuctions', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('package_sample_id')->unsigned()->index()->nullable();
                $table->string('instruction')->nullable();
            });
        }

        Schema::table('package_sample_special_instuctions', function (Blueprint $table) {
            $table->foreign('package_sample_id')->references('id')->on('package_samples')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('package_samples', 'description')) {
            Schema::table('package_samples', function($table) {
                $table->dropColumn('description');
            });
        }

        Schema::table('package_sample_special_instuctions', function (Blueprint $table) {
            $table->dropForeign('package_sample_special_instuctions_package_sample_id_foreign');
        });
        Schema::dropIfExists('package_sample_special_instuctions');

    }
}
