<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryBulkUpdatesCollection extends JsonResource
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
            'deliveries' => array_map(function ($item) {
                return [
                    'id' => $item->id,
                    'delivery_id' => $item->delivery_id,
                    'ready_for_pickup' => $item->ready_for_pickup,
                    'delivery_date' => $item->delivery_date
                ];
            }, $this->all())
        ];
    }
}
