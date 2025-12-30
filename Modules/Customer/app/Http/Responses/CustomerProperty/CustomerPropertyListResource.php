<?php

namespace Modules\Customer\Http\Responses\CustomerProperty;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;

/**
 * @CustomerResource
 */
class CustomerPropertyListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'customer_id' => $this->customer_id,
            'business_name' => $this->business_name,
            'region_name' => $this->region_name,
            'region_state' => $this->region_state,
            'settings' => $this->settings,
            'identifier' => $this->identifier,
            'is_active' => $this->is_active,
            'reason' => $this->reason,
            'territory_managers' => UserShortResource::collection($this->territoryManagers),
            'customer_property_managers' => UserShortResource::collection($this->managers),
        ];
    }
}
