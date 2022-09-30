<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class PackageStatusResource extends JsonResource
{
    protected $statuses = [];

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $dataArr = $this->resource->toArray();
        $data['order_number'] = $dataArr['order_number'];
        $data['tracking_number'] = $dataArr['tracking_number'];
        $data['weight'] = $dataArr['weight'];
        $data['weight_uom'] = $dataArr['weight_uom'];

        $recentStatus = $this->recent_status ? $this->recent_status->toArray() : null;
        $data['status']['delivery_status'] = Arr::get($recentStatus, 'delivery_status');
        $data['status']['delivery_status_codes'] = Arr::get($recentStatus, 'delivery_status_codes');
        $data['status']['delivery_status_description'] = Arr::get($recentStatus, 'delivery_status_description');
        $data['status']['delivery_status_received_at'] = Arr::get($recentStatus, 'delivery_status_received_at');
        $data['status']['expected_delivery_date'] = Arr::get($recentStatus, 'expected_delivery_date');
        $data['status']['estimated_delivery_date'] = Arr::get($recentStatus, 'estimated_delivery_date');

        $data['history'] = [];

        foreach ($this->history as $item) {
            $historyArr = $item->toArray();
            $history = [];
            $history['status'] = $historyArr['status'];
            $history['status_ui'] = $historyArr['status_ui'];
            $date = new Carbon($historyArr['date']);
            $history['date'] = $date;

            $data['history'][] = $history;
        }

        $dropoffAddress = $this->delivery->dropoff_address->toArray();
        $dropoffAddressProvinceState = $this->delivery->dropoff_address->province_state->toArray();
        $data['delivery']['dropoff_address']['city'] = Arr::get($dropoffAddress, 'city');
        $data['delivery']['dropoff_address']['province_state_code'] = Arr::get($dropoffAddressProvinceState, 'code');
        $data['delivery']['dropoff_address']['province_state_name'] = Arr::get($dropoffAddressProvinceState, 'name');
        $data['delivery']['status'] = $this->delivery->recent_status() ? $this->delivery->recent_status()->toArray() : null;

        return $data;
    }
}

