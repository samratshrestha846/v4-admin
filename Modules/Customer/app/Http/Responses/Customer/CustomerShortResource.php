<?php

namespace Modules\Customer\Http\Responses\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @CustomerResource
 */

/**
 * @OA\Schema(
 *     description="Customer Short Resource",
 *     title="Customer Model",
 *     schema="CustomerShortResources",
 *
 *     @OA\Xml(
 *         name="CustomerShortResources"
 *     ),
 *
 *     @OA\Property(property="id", type="number", example=1),
 *     @OA\Property(property="business_name", type="string", example="AACO"),
 * )
 */
class CustomerShortResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'business_name' => $this->business_name,
            'referrer_id' => $this->referrer_id,
        ];
    }
}
