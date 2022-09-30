<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $store = $this->resource->toArray();

        $store['open_hours'] = [
            $this->resource->open_hours->toArray()
        ];
        $store['address'] = $this->resource->address ? new AddressResource($this->resource->address) : null;
        $store['contact'] = $this->resource->contact ? $this->resource->contact->toArray() : null;

        return $store;
    }
}
