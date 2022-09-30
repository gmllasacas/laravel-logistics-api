<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\ProvinceState;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StateSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('province_states')->truncate();


        $country = Country::where('code', 'US')->first();

        $path = storage_path() . "/geodata/us_states.json";
        $list = json_decode(file_get_contents($path), true);

        foreach ($list as $item) {
            ProvinceState::create([
                'code' => $item['code'],
                'name' => $item['name'],
                'country_id' => $country->id
            ]);
        }

        $country = Country::where('code', 'CA')->first();

        $path = storage_path() . "/geodata/ca_provinces.json";
        $list = json_decode(file_get_contents($path), true);

        foreach ($list as $item) {
            ProvinceState::create([
                'code' => $item['code'],
                'name' => $item['name'],
                'country_id' => $country->id
            ]);
        }
    }
}
