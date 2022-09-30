<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropWebhookPOD extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('proof_of_deliveries', 'webhook_payload')) {
            Schema::table('proof_of_deliveries', function($table) {
                $table->dropColumn('webhook_payload');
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
        if (!Schema::hasColumn('proof_of_deliveries', 'webhook_payload')) {
            Schema::table('proof_of_deliveries', function (Blueprint $table) {
                $table->json('webhook_payload')
                    ->nullable()
                    ->after('approver_name');
            });
        }
    }
}
