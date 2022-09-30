<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DeliveryStatusesCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     *
     * @throws \Exception
     */
    public function toArray($request)
    {
        return [
            'statuses' => array_map(function ($item) {
                return [
                    'id' => $item->id,
                    'tracking_number' => $item->package->tracking_number,
                    'delivery_status' => $item->delivery_status,
                    'delivery_status_code' => $item->delivery_status_codes,
                    'delivery_status_description' => $item->delivery_status_description,
                    'delivery_status_received_at' => $item->delivery_status_received_at,
                    'customer_name' => $item->customer_name,
                    'epod' => $item->epod,
                    'signature' => $item->signature
                ];

            }, $this->all())
        ];
    }
}
