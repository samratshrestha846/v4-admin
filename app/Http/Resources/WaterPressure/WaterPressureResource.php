<?php

namespace App\Http\Resources\WaterPressure;

use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @WaterPressureResource
 */
class WaterPressureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'site_id' => $this->site_id,
            'pressure' => $this->pressure,
        ];
    }
}
