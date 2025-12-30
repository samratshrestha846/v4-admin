<?php

namespace App\Http\Resources\TransportEmissionTracker;

use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

class TransportEmissionTrackerListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|JsonSerializable
     */
    public function toArray($request): array
    {
        return parent::toArray($request);
    }
}
