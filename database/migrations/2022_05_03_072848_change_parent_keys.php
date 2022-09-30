<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeParentKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('deliveries', 'old_id')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->dropPrimary('id');
            });

            Schema::table('deliveries', function (Blueprint $table) {
                $table->renameColumn('id', 'old_id');
            });

            Schema::table('deliveries', function (Blueprint $table) {
                $table->string('old_id')->change();
            });
        }

        Schema::table('deliveries', function (Blueprint $table) {
            $table->id()->first();
        });

        $tables = [
            'contacts',
            'delivery_statuses',
            'delivery_windows',
            'packages',
            'proof_of_deliveries'
        ];

        foreach ($tables as $name) {
            if (!Schema::hasColumn($name, 'old_delivery_id')) {
                Schema::table($name, function (Blueprint $table) use ($name) {
                    $table->dropIndex($name.'_delivery_id_index');
                });

                if (Schema::hasColumn($name, 'delivery_id')) {
                    Schema::table($name, function (Blueprint $table) {
                        $table->renameColumn('delivery_id', 'old_delivery_id');
                    });
                }

                Schema::table($name, function (Blueprint $table) {
                    $table->bigInteger('delivery_id')->index()->after('id');
                });
            }
        }

        $deliveries = \App\Models\Delivery::all();

        foreach ($deliveries as $delivery) {
            \App\Models\Contact::query()
                ->where('old_delivery_id', $delivery->old_id)
                ->update(['delivery_id' => $delivery->id]);

            \App\Models\DeliveryStatus::query()
                ->where('old_delivery_id', $delivery->old_id)
                ->update(['delivery_id' => $delivery->id]);

            \App\Models\DeliveryWindow::query()
                ->where('old_delivery_id', $delivery->old_id)
                ->update(['delivery_id' => $delivery->id]);

            \App\Models\Package::query()
                ->where('old_delivery_id', $delivery->old_id)
                ->update(['delivery_id' => $delivery->id]);

            \App\Models\ProofOfDelivery::query()
                ->where('old_delivery_id', $delivery->old_id)
                ->update(['delivery_id' => $delivery->id]);
        }

        foreach ($tables as $name) {
            if (Schema::hasColumn($name, 'old_delivery_id')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->dropColumn('old_delivery_id');
                });
            }
        }

        if (Schema::hasColumn('deliveries', 'old_id')) {
            Schema::table('deliveries', function (Blueprint $table) {
                $table->dropColumn('old_id');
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
