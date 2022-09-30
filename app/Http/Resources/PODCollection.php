<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PODCollection extends ResourceCollection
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
            'pods' => array_map(function ($item) {
                return [
                    'created_at' => $item->created_at,
                    'delivery_status_code' => $item->delivery_status_code,
                    'approver_name' => $item->approver_name,
                    'url' => $item->url
                ];

            }, $this->all())
        ];
    }
}
