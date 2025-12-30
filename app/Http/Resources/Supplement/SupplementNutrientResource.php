<?php

namespace App\Http\Resources\Supplement;

use App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Supplement Nutrient Resource",
 *      title="Supplement Nutrient Resource",
 *      schema="SupplementNutrientResource",
 *
 *      @OA\Xml(
 *          name="SupplementNutrientResource"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::ID, type="int",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::NAME, type="string",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER, type="boolean",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR, type="float"),
 * )
 */
class SupplementNutrientResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            SupplementNutrientColumnConstantInterface::ID => $this->resource->getAttribute(
                SupplementNutrientColumnConstantInterface::ID
            ),
            SupplementNutrientColumnConstantInterface::NAME => $this->resource->getAttribute(
                SupplementNutrientColumnConstantInterface::NAME
            ),
            SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER => $this->resource->getAttribute(
                SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER
            ),
            SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR => $this->resource->getAttribute(
                SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR
            ),
        ];
    }
}
