<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Package;
use App\Models\PackageSample;
use Illuminate\Database\Seeder;

class PilotCustomerPackageDetailsSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customer = Customer::query()->where('name', 'Piano Piano')->first();

        if ($customer) {
            $sample = new PackageSample();
            $sample->customer_id = $customer->id;
            $sample->value_currency = Package::CURRENCY['CAD'];
            $sample->weight_uom = Package::WEIGHT['LBS'];
            $sample->length = 12;
            $sample->height = 12;
            $sample->width = 12;
            $sample->dimension_uoms = Package::DIMENSION['IN'];
            $sample->save();
        }
    }
}
