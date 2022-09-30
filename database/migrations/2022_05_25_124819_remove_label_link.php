<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveLabelLink extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('packages', 'label_link')) {
            Schema::table('packages', function($table) {
                $table->dropColumn('label_link');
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
        if (!Schema::hasColumn('packages', 'label_link')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->string('label_link')
                    ->nullable()
                    ->after('tracking_number');
            });
        }
    }
}
