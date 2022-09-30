<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PODIndex extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proof_of_deliveries', function (Blueprint $table) {
            $table->index(['delivery_id', 'delivery_status_code']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proof_of_deliveries', function (Blueprint $table) {
            $table->dropIndex('proof_of_deliveries_delivery_id_delivery_status_code_index');
        });
    }
}
