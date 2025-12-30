<?php

namespace App\Http\Resources\Log;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;

class LogShortResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            'description' => $this->resource->getAttribute('description'),
            'created_at' => $this->resource->getAttribute('created_at'),
            'user' => UserShortResource::make($this->resource->getAttribute('user')),
        ];
    }
}
