<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DoserUsageColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    title: 'DoserUsageResource',
    description: 'DoserUsage resource',
    properties: [
        new OA\Property(
            property: DoserUsageColumnConstant::ID,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: DoserUsageColumnConstant::DEVICE_ID,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: DoserUsageColumnConstant::DOSE_COUNT,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: DoserUsageColumnConstant::PUMP_SECOND,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: DoserUsageColumnConstant::WATER_IN_LITRE,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: DoserUsageColumnConstant::NUTRIENT_IN_LITRE,
            type: 'integer',
            readOnly: true,
            example: 1
        ),
        new OA\Property(
            property: 'created_at',
            type: 'string',
            readOnly: true,
            example: '2021-09-09T09:09:09.000000Z'
        ),
        new OA\Property(
            property: 'updated_at',
            type: 'string',
            readOnly: true,
            example: '2021-09-09T09:09:09.000000Z'
        ),
    ],
    xml: new OA\Xml(name: 'DoserUsageResource')
)]
class DoserUsageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            DoserUsageColumnConstant::ID => $this->resource->getAttribute(DoserUsageColumnConstant::ID),
            DoserUsageColumnConstant::DEVICE_ID => $this->resource->getAttribute(DoserUsageColumnConstant::DEVICE_ID),
            DoserUsageColumnConstant::DOSE_COUNT => $this->resource->getAttribute(DoserUsageColumnConstant::DOSE_COUNT),
            DoserUsageColumnConstant::PUMP_SECOND => $this->resource->getAttribute(DoserUsageColumnConstant::PUMP_SECOND),
            DoserUsageColumnConstant::WATER_IN_LITRE => $this->resource->getAttribute(DoserUsageColumnConstant::WATER_IN_LITRE),
            DoserUsageColumnConstant::NUTRIENT_IN_LITRE => $this->resource->getAttribute(DoserUsageColumnConstant::NUTRIENT_IN_LITRE),
            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),
        ];
    }
}
