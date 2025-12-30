<?php

namespace App\Http\Resources\LIvestock;

use App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @LivestockRequest
 *
 * @OA\Schema (
 *     description="Livestock Resource",
 *     title="Livestock Resource",
 *     schema="LivestockResource",
 *
 *     @OA\Xml(
 *         name="LivestockResource"
 *     ),
 *
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::ID, type="integer", format="int64", example=1),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::NAME, type="string", example="Cattle"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::EMISSION_FACTOR, type="float", format="int64",example="1"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR, type="bool", example=0),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::AE_TO_DSE_FACTOR, minimum=0.1, type="float", example=6),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER, minimum=1, type="float", example=30),
 *
 * )
 */
class LivestockResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            LivestockColumnConstants::ID => $this->resource->getAttribute(LivestockColumnConstants::ID),
            LivestockColumnConstants::NAME => $this->resource->getAttribute(LivestockColumnConstants::NAME),
            LivestockColumnConstants::EMISSION_FACTOR => $this->resource->getAttribute(LivestockColumnConstants::EMISSION_FACTOR),
            LivestockColumnConstants::AE_TO_DSE_FACTOR => $this->resource->getAttribute(LivestockColumnConstants::AE_TO_DSE_FACTOR),
            LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR => $this->resource->getAttribute(LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR),
        ];
    }
}
