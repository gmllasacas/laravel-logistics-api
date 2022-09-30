<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PackageTrackingNumberUnique extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //fix old records with duplicates
        $items = \App\Models\Package::query()
            ->select(\Illuminate\Support\Facades\DB::raw('tracking_number, count(id) as c'))
            ->groupBy('tracking_number')
            ->having('c', '>', 1)
            ->get();

        foreach ($items as $item) {
            $packages = \App\Models\Package::query()
                ->where('tracking_number', $item->tracking_number)
                ->get();

            foreach ($packages as $package) {
                $package->tracking_number = \Illuminate\Support\Str::random();
                $package->save();
            }
        }

        Schema::table('packages', function (Blueprint $table) {
            $table->unique('tracking_number');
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
