<?php

namespace Modules\Customer\Http\Responses\CustomerProperty;

use App\Http\Resources\CustomerSubscription\CustomerSubscriptionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;

/**
 * @CustomerDetailResource
 */
class CustomerPropertyDetailResource extends JsonResource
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
            'settings' => $this->settings,
            'identifier' => $this->identifier,
            'region' => $this->whenLoaded('region'),
            'customer' => $this->whenLoaded('customer'),
            'customer_subscriptions' => CustomerSubscriptionResource::collection($this->whenLoaded('customerSubscription') ?: []),
            'customer_property_managers' => UserShortResource::collection($this->whenLoaded('managers')),
            'territory_managers' => UserShortResource::collection($this->whenLoaded('territoryManagers')),
            'created_at' => $this->created_at,
        ];
    }
}
