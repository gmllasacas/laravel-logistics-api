<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageStatusesUpdate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('package_statuses', 'extra_info')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('extra_info');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'comments')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('comments')
                    ->nullable()
                    ->after('last_updated_at');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'expected_delivery_date')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->dateTime('expected_delivery_date')
                    ->nullable()
                    ->after('comments');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'estimated_delivery_date')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->dateTime('estimated_delivery_date')
                    ->nullable()
                    ->after('expected_delivery_date');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'received_by')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('received_by')
                    ->nullable()
                    ->after('estimated_delivery_date');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'relation')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('relation')
                    ->nullable()
                    ->after('received_by');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'epod')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('epod')
                    ->nullable()
                    ->after('relation');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'signature')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('signature')
                    ->nullable()
                    ->after('epod');
            });
        }

        if (!Schema::hasColumn('package_statuses', 'customer_name')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('customer_name')
                    ->nullable()
                    ->after('signature');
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
        if (!Schema::hasColumn('package_statuses', 'extra_info')) {
            Schema::table('package_statuses', function (Blueprint $table) {
                $table->string('extra_info')
                    ->nullable()
                    ->after('webhook_payload');
            });
        }

        if (Schema::hasColumn('package_statuses', 'comments')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('comments');
            });
        }

        if (Schema::hasColumn('package_statuses', 'expected_delivery_date')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('expected_delivery_date');
            });
        }

        if (Schema::hasColumn('package_statuses', 'estimated_delivery_date')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('estimated_delivery_date');
            });
        }

        if (Schema::hasColumn('package_statuses', 'received_by')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('received_by');
            });
        }

        if (Schema::hasColumn('package_statuses', 'relation')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('relation');
            });
        }

        if (Schema::hasColumn('package_statuses', 'epod')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('epod');
            });
        }

        if (Schema::hasColumn('package_statuses', 'signature')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('signature');
            });
        }

        if (Schema::hasColumn('package_statuses', 'customer_name')) {
            Schema::table('package_statuses', function($table) {
                $table->dropColumn('customer_name');
            });
        }
    }
}
