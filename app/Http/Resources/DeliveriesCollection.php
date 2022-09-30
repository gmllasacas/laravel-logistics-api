<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveriesCollection extends JsonResource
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
            'per_page' => (int) $this->perPage(),
            'current_page' => (int) $this->currentPage(),
            'last_page' => (int) $this->lastPage(),
            'items' => array_map(function ($item) {
                return new FullDeliveryResource($item);
            }, $this->items())
        ];
    }
}
