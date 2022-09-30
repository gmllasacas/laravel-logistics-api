<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryUpdatesCollection extends JsonResource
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
            'statuses' => array_map(function ($item) use ($request) {
                $pods = explode(',', $item->pod);

                $data = $item->toArray();
                $data['pod'] = $pods;
                $data['order_number'] = $request->input('order_number');
                $date = new Carbon($data['date']);
                $data['date'] = $date;

                return $data;
            }, $this->all())
        ];
    }
}
