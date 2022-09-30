<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProofOfDeliveryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('proof_of_deliveries')) {
            Schema::create('proof_of_deliveries', function (Blueprint $table) {
                $table->id();
                $table->uuid('delivery_id')->index();
                $table->string('delivery_status_code')->nullable();
                $table->json('pod')->nullable();
                $table->json('webhook_payload')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('proof_of_deliveries');
    }
}
