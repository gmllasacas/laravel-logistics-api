<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DeliveryLabelsCollection extends ResourceCollection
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
            'delivery_id' => $request->route()->parameter('delivery_id'),
            'labels' => array_map(function ($item) {
                return [
                    'tracking_number' => $item->package->tracking_number,
                    'label_url' => $item->label_url,
                ];

            }, $this->all())
        ];
    }
}
