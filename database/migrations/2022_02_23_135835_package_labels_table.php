<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageLabelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('package_labels')) {
            Schema::create('package_labels', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('package_id')->index()->nullable();
                $table->string('label_url')->nullable();
                $table->json('webhook_payload')->nullable();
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
        Schema::dropIfExists('package_labels');
    }
}
