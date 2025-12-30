<?php

namespace Modules\Customer\Http\Responses\CustomerProperty;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;

/**
 * @OA\Schema (
 *     description="CustomerProperty Model",
 *     title="CustomerProperty model",
 *     schema="CustomerPropertyShortResource",
 *
 *     @OA\Xml(
 *     name="CustomerPropertyShortResource"
 *    ),
 *
 *     @OA\Property (property="name", type="string", description="Name", title="Name", example="Brunnet"),
 *     @OA\Property (property="region_id", type="integer", description="Region Id", title="Region Id", example="1"),
 *     @OA\Property (property="customer_id", type="integer", description="Customer Id", title="Customer Id", example="1"),
 *     @OA\Property (property="created_at", type="string", format="date", description="created at", title="Created At", example="1"),
 *     @OA\Property (property="cerestag_identifier", type="string", format="uuid", description="Ceres Tag Identifier", title="Ceres Tag Identifier", example="1"),
 * )
 */
class CustomerPropertyShortResource extends JsonResource
{
    public function toArray($request): array
    {
        $data = [
            CustomerPropertyColumnConstant::ID => $this->resource->id,
            CustomerPropertyColumnConstant::NAME => $this->resource->getAttribute(CustomerPropertyColumnConstant::NAME),
            CustomerPropertyColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(CustomerPropertyColumnConstant::CUSTOMER_ID),
            'created_at' => $this->created_at,
            CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER => $this->resource->getAttribute(CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER),
        ];

        return $data;
    }
}
