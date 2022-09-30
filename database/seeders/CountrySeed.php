<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CountrySeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('countries')->truncate();

        $path = storage_path() . "/geodata/countries.json";
        $list = json_decode(file_get_contents($path), true);

        foreach ($list as $item) {
            Country::create([
                'code' => $item['code'],
                'name' => $item['name'],
            ]);
        }
    }
}
