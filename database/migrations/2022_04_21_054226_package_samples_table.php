<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageSamplesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('package_samples')) {
            Schema::create('package_samples', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('customer_id')->index();
                $table->string('name')->nullable();
                $table->decimal('value')->default(0);
                $table->string('value_currency')->nullable();
                $table->decimal('weight')->default(0);
                $table->string('weight_uom')->nullable();
                $table->decimal('length')->default(0);
                $table->decimal('height')->default(0);
                $table->decimal('width')->default(0);
                $table->string('dimension_uoms')->nullable();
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
        Schema::dropIfExists('package_samples');
    }
}
