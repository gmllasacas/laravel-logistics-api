<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDeliveryType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $deliveries = \App\Models\Delivery::all();
        foreach ($deliveries as $item) {
            switch ($item->type) {
                case 'pointtopoint':
                    $item->type = 'PP';
                    break;
                case 'consolidated':
                    $item->type = 'LM';
                    break;
                default:
                    break;
            }
            $item->save();
        }

        $orderTypeSettings = \App\Models\OrderTypeSettings::all();
        foreach ($orderTypeSettings as $item) {
            switch ($item->type) {
                case 'pointtopoint':
                    $item->type = 'PP';
                    break;
                case 'consolidated':
                    $item->type = 'LM';
                    break;
                default:
                    break;
            }
            $item->save();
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
