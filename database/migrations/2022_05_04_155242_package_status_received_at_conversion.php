<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageStatusReceivedAtConversion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $statuses = \App\Models\PackageStatus::all();

        foreach ($statuses as $status) {
            $date = new \DateTime($status->delivery_status_received_at, new \DateTimeZone('America/New_York'));
            $date->setTimezone(new \DateTimeZone('UTC'));

            $status->delivery_status_received_at = $date->format('Y-m-d H:i:s');
            $status->save();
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
