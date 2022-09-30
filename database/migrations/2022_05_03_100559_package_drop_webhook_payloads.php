<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageDropWebhookPayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('package_labels', 'webhook_payload')) {
            Schema::table('package_labels', function($table) {
                $table->dropColumn('webhook_payload');
            });
        }

        if (Schema::hasColumn('package_statuses', 'webhook_payload')) {
            Schema::table('package_statuses', function($table) {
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
        if (!Schema::hasColumn('package_labels', 'webhook_payload')) {
            Schema::table('package_labels', function (Blueprint $table) {
                $table->json('webhook_payload')
                    ->nullable()
                    ->after('label_url');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'webhook_payload')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->json('webhook_payload')
                    ->nullable()
                    ->after('customer_name');
            });
        }
    }
}
