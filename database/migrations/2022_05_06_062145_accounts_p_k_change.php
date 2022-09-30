<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AccountsPKChange extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('accounts', 'guid')) {
            Schema::table('accounts', function (Blueprint $table) {
                $table->dropPrimary('id');
            });

            Schema::table('accounts', function (Blueprint $table) {
                $table->renameColumn('id', 'guid');
            });

            Schema::table('accounts', function (Blueprint $table) {
                $table->string('guid', 36)->unique()->index()->change();
            });

            Schema::table('accounts', function (Blueprint $table) {
                $table->id()->first();
            });
        }

        $tables = [
            'customers',
            'deliveries',
            'service_subscriptions',
            'users',
        ];

        foreach ($tables as $name) {
            if (!Schema::hasColumn($name, 'old_account_id')) {
                if ($name != 'service_subscriptions') {
                    Schema::table($name, function (Blueprint $table) use ($name) {
                        $table->dropIndex($name.'_account_id_index');
                    });
                }

                Schema::table($name, function (Blueprint $table) {
                    $table->renameColumn('account_id', 'old_account_id');
                });

                Schema::table($name, function (Blueprint $table) {
                    $table->bigInteger('account_id')->index()->unsigned()->after('id');
                });
            }
        }

        $accounts = \App\Models\Account::all();

        foreach ($accounts as $account) {
            \App\Models\Delivery::query()
                ->where('old_account_id', $account->guid)
                ->update(['account_id' => $account->id]);

            \App\Models\Customer::query()
                ->where('old_account_id', $account->guid)
                ->update(['account_id' => $account->id]);

            \App\Models\ServiceSubscription::query()
                ->where('old_account_id', $account->guid)
                ->update(['account_id' => $account->id]);

            \App\Models\User::query()
                ->where('old_account_id', $account->guid)
                ->update(['account_id' => $account->id]);
        }

        foreach ($tables as $name) {
            if (Schema::hasColumn($name, 'old_account_id')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->dropColumn('old_account_id');
                });
            }

            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->foreign('account_id')->references('id')->on('accounts');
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
        //
    }
}
