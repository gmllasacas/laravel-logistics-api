<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeliveryOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('delivery_options')) {
            Schema::create('delivery_options', function (Blueprint $table) {
                $table->id();
                $table->string('type');
            });

            $list = [
                1 => 'Standard Drop',
                2 => 'Over the Threshold',
                3 => 'Room of Choice',
                4 => 'Assembly',
                5 => 'Removal of Old Materials',
                6 => 'Removal of Dunnage',
                7 => 'Exchange',
                8 => 'Additional Insurance'
            ];

            foreach ($list as $id => $type) {
                $option = new \App\Models\DeliveryOption();
                $option->id = $id;
                $option->type = $type;
                $option->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('delivery_options');
    }
}
