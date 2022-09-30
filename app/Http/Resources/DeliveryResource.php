<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'delivery_id' => $this->delivery_id,
            'delivery_date' => $this->delivery_date,
            'pickup' => $this->pickup_address->toArray(),
            'dropoff' => $this->dropoff_address->toArray(),
            'delivery_windows' => []
        ];

        foreach ($this->delivery_windows as $item) {
            $data['delivery_windows'][] = $item->toArray();
        }

        return $data;
    }
}
