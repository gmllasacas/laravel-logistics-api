<?php

namespace Database\Seeders;

use App\Models\StoreContact;
use Illuminate\Database\Seeder;

class PickupStoreContactSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $store = \App\Models\Store::query()
            ->where('store_id', 'PP01')
            ->first();

        $contact = new StoreContact();
        $contact->first_name = 'Aidan';
        $contact->last_name = 'Pascoe';
        $contact->email = 'orders@pianopianotherestaurant.com';
        $contact->phone_number = '+14163177873';
        $contact->store_id = $store->id;
        $contact->save();
    }
}
