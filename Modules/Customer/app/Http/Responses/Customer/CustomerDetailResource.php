<?php

namespace Modules\Customer\Http\Responses\Customer;

use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @CustomerDetailResource
 */
class CustomerDetailResource extends JsonResource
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
            'business_name' => $this->business_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subscribed_products' => $this->subscribed_products,
            'trading_name' => $this->trading_name,
            'abn' => $this->abn,
            'properties' => $this->whenLoaded('customerProperties'),
            'users' => $this->whenLoaded('user'),
        ];
    }
}
