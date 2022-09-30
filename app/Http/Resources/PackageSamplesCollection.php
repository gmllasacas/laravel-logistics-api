<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PackageSamplesCollection extends ResourceCollection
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
            return new PackageSampleResource($item);
        }, $this->all());
    }
}
