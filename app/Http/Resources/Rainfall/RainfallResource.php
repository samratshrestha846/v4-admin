<?php

namespace App\Http\Resources\Rainfall;

use App\Models\Concerns\ColumnConstants\RainfallColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     description="Rainfall Resource",
 *     title="Rainfall Model",
 *     schema="RainfallResource",
 *
 *     @OA\Xml(
 *         name="RainfallResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\RainfallColumnConstant::SITE_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\RainfallColumnConstant::DEVICE_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\RainfallColumnConstant::RAINFALL, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\RainfallColumnConstant::DATE, type="string"),
 * )
 */
class RainfallResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            RainfallColumnConstant::SITE_ID => $this->resource->getAttribute(RainfallColumnConstant::SITE_ID),
            RainfallColumnConstant::DEVICE_ID => $this->resource->getAttribute(RainfallColumnConstant::DEVICE_ID),
            RainfallColumnConstant::RAINFALL => $this->resource->getAttribute(RainfallColumnConstant::RAINFALL),
            RainfallColumnConstant::DATE => $this->resource->getAttribute(RainfallColumnConstant::DATE),
        ];
    }
}
