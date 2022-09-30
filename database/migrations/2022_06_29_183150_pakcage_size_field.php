<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PakcageSizeField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('packages', 'size')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->string('size')
                    ->nullable()
                    ->after('dimension_uoms');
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
        if (Schema::hasColumn('packages', 'size')) {
            Schema::table('packages', function($table) {
                $table->dropColumn('size');
            });
        }
    }
}
