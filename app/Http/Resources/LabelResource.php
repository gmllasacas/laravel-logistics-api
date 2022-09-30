<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LabelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'delivery_id' => $request->route()->parameter('delivery_id'),
            'tracking_number' => $request->route()->parameter('tracking_number'),
            'label_url' => $this->resource ? $this->label_url : null,
        ];
    }
}
