<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $item = $this->resource->toArray();
        $item['province_state'] = $this->province_state->toArray();
        $item['country'] = $this->country->toArray();

        return $item;
    }
}
