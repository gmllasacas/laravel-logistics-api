<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PodApproverField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('proof_of_deliveries', 'approver_name')) {
            Schema::table('proof_of_deliveries', function (Blueprint $table) {
                $table->string('approver_name')
                    ->nullable()
                    ->after('pod');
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
        if (Schema::hasColumn('proof_of_deliveries', 'approver_name')) {
            Schema::table('proof_of_deliveries', function($table) {
                $table->dropColumn('approver_name');
            });
        }
    }
}
