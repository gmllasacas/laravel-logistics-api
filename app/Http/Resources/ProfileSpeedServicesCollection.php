<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProfileSpeedServicesCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     *
     * @throws \Exception
     */
    public function toArray($request)
    {
        return array_map(function ($item) {
            $data = [
                'delivery_speed' => $item->delivery_speed,
                'hours' => $item->hours,
                'p2p_cut_off' => $item->p2p_cut_off,
                'consolidated_cut_off' => $item->pivot->consolidated_cut_off
            ];

            return $data;

        }, $this->all());
    }
}
