<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveriesIndices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->index('delivery_id');
            $table->index('delivery_date');
            $table->index('last_status');
            $table->index('created_at');
        });

        //Fix for all records to not have fatal error on duplicating empty string
        $items = \App\Models\Delivery::query()
            ->whereNull('delivery_id')
            ->orWhere('delivery_id', '')
            ->get();

        foreach ($items as $item) {
            $item->generateDeliveryId();
            $item->save();
        }

        Schema::table('deliveries', function (Blueprint $table) {
            $table->unique('delivery_id');
        });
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
