<?php

namespace App\Http\Resources\Supplement;

use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema (
 *      description="Supplement Resource",
 *      title="Supplement Resource",
 *      schema="SupplementResource",
 *
 *      @OA\Xml(
 *          name="SupplementResource"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::ID, type="int",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::EXTERNAL_DEVICE_ID, type="int",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::NAME, type="string",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::SLUG, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::NUTRITION, type="object"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::DENSITY, type="float"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::IS_ACTIVE, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::METHANE_REDUCING_FACTOR, type="numeric", example=73),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::STANDARD_CONCENTRATION, type="numeric", example=73),
 * )
 */
class SupplementResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            SupplementColumnConstant::ID => $this->resource->getAttribute(SupplementColumnConstant::ID),
            SupplementColumnConstant::EXTERNAL_DEVICE_ID => (int) $this->resource->getAttribute(
                SupplementColumnConstant::EXTERNAL_DEVICE_ID
            ),
            SupplementColumnConstant::NAME => $this->resource->getAttribute(SupplementColumnConstant::NAME),
            SupplementColumnConstant::SLUG => $this->resource->getAttribute(SupplementColumnConstant::SLUG),
            SupplementColumnConstant::NUTRITION => $this->getNutritionObject(),
            SupplementColumnConstant::DENSITY => $this->resource->getAttribute(SupplementColumnConstant::DENSITY),
            SupplementColumnConstant::IS_ACTIVE => $this->resource->getAttribute(SupplementColumnConstant::IS_ACTIVE),
            SupplementColumnConstant::METHANE_REDUCING_FACTOR => $this->resource->getAttribute(SupplementColumnConstant::METHANE_REDUCING_FACTOR),
            SupplementColumnConstant::STANDARD_CONCENTRATION => $this->resource->getAttribute(SupplementColumnConstant::STANDARD_CONCENTRATION),
        ];
    }

    private function getNutritionObject(): ?object
    {
        if (is_array(
            $this->resource->getAttribute(SupplementColumnConstant::NUTRITION)
        ) || empty($this->resource->getAttribute(SupplementColumnConstant::NUTRITION))) {
            return null;
        }
        /** @var object $resource */
        $resource = $this->resource->getAttribute(SupplementColumnConstant::NUTRITION);
        $properties = array_keys(get_object_vars($resource));
        foreach ($properties as $property) {
            if ($resource->{$property} * 1 > 0) {
                $resource->{$property} = (float) $resource->{$property};
            }
        }

        return $resource;
    }
}
