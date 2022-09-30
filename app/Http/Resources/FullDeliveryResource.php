<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FullDeliveryResource extends JsonResource
{
    protected $statuses = [];

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = $this->resource->toArray();
        $data['price'] = number_format(count($this->packages) * 2.50, 2);
        $data['delivery_windows'] = [];
        $data['pickup_address'] = $this->pickup_address->toArray();
        $data['pickup_contacts'] = $this->pickup_contact->toArray();
        $data['dropoff_address'] = $this->dropoff_address->toArray();
        $data['dropoff_contacts'] = $this->dropoff_contact->toArray();
        $data['status'] = $this->recent_status() ? $this->recent_status()->toArray() : null;
        $data['packages'] = [];

        foreach ($this->packages as $item) {
            $package = $item->toArray();
            $package['special_instructions'] = [];
            foreach ($item->special_instructions as $instruction) {
                $package['special_instructions'][] = $instruction->instruction;
            }

            $package['status'] = $item->recent_status ? $item->recent_status->toArray() : null;

            $data['packages'][] = $package;
        }

        foreach ($this->delivery_windows as $item) {
            $data['delivery_windows'][] = $item->toArray();
        }

        return $data;
    }
}
