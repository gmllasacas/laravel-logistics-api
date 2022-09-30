<?php

namespace Database\Seeders;

use App\Models\OpenHour;
use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreOpenHoursSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $store = Store::query()->where('name', 'Test store')->first();

        if ($store) {
            try {
                $hours = new OpenHour();
                $hours->store_id = $store->id;
                $hours->start_time = '05:00:00';
                $hours->end_time = '13:00:00';
                $hours->save();
            } catch (\Throwable $e) {
                echo $e->getMessage().PHP_EOL;
            }
        }
    }
}
