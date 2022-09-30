<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageSampleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = $this->resource->toArray();

        $data['special_instructions'] = [];
        foreach ($this->special_instructions as $instruction) {
            $data['special_instructions'][] = $instruction->instruction;
        }

        return $data;
    }
}
