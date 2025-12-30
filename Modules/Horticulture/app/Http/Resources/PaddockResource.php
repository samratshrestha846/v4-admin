<?php

namespace Modules\Horticulture\Http\Resources;

use App\Http\Resources\Region\RegionListResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Customer\Http\Responses\Customer\CustomerShortResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *     description="Paddock Resource",
 *     title="Paddock Resource",
 *     schema="PaddockResource",
 *
 *     @OA\Xml(
 *         name="PaddockResource"
 *     ),
 *
 *     @OA\Property(property="id", type="integer", format="int64",example="1"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::NAME, type="string", example="Paddock"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::AREA_IN_HECTARE, type="float", example="10.10"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::CUSTOMER_ID, type="integer", format="int64",example="1"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::CUSTOMER_PROPERTY_ID, type="integer", format="int64",example="1"),
 * )
 */
class PaddockResource extends JsonResource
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
            PaddockColumnConstant::NAME => $this->resource->getAttribute(PaddockColumnConstant::NAME),
            PaddockColumnConstant::AREA_IN_HECTARE => $this->resource->getAttribute(PaddockColumnConstant::AREA_IN_HECTARE),
            PaddockColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(PaddockColumnConstant::CUSTOMER_ID),
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(PaddockColumnConstant::CUSTOMER_PROPERTY_ID),
            'customer' => $this->whenLoaded('customerProperty') ? CustomerShortResource::make($this->resource->getAttribute('customerProperty')?->customer) : null,
            'customer_property' => $this->whenLoaded('customer') ? CustomerPropertyShortResource::make($this->resource->getAttribute('customerProperty')) : null,
            'blocks_count' => (int) $this->resource->getAttribute('blocks_count'),
            'region' => $this->whenLoaded('customer') ? RegionListResource::make($this->resource->getAttribute('customerProperty')->region) : null,
        ];
    }
}
