<?php

namespace App\Http\Resources\CustomerSubscription;

use App\Http\Resources\Supplement\SupplementResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerSubscriptionColumnConstant;

/**
 * @CustomerSubscriptionResource
 */
class CustomerSubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        return [
            'id' => (int) $this->resource->getAttribute('id'),
            // @Todo: cost per liter must be integer, for now existing app is considering as string
            CustomerSubscriptionColumnConstant::COST_PER_LTR => $this->resource
                ->getAttribute(CustomerSubscriptionColumnConstant::COST_PER_LTR),

            // @Todo: this is type of boolean but existing mobile app is considering as integer
            CustomerSubscriptionColumnConstant::IS_ACTIVE => $this->resource
                ->getAttribute(CustomerSubscriptionColumnConstant::IS_ACTIVE),

            'supplement' => SupplementResource::make($this->resource->getAttribute('supplement')),
        ];
    }
}
