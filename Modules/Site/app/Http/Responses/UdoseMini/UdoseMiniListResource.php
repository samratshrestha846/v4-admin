<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseMini;

use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

class UdoseMiniListResource extends JsonResource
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
            'name' => $this->name,
            'site_number' => $this->site_number,
            'credit_until' => $this->credit_until,
            'credit_type' => $this->credit_type,
            'status' => $this->status,
            'device' => $this->whenLoaded('device'),
            'customer_property' => $this->whenLoaded('customerProperty'),
        ];
    }
}
