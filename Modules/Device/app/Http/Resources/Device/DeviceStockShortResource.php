<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceStockShortResource',
    description: 'Short Device Stock Resource',
    properties: [
        new OA\Property(
            property: DeviceStockColumnConstant::STOCK_TYPE_NAME,
            type: 'string'
        ),
        new OA\Property(
            property: DeviceStockColumnConstant::STATUS_UPDATED_BY,
            type: 'array',
            items: new OA\Items(type: 'object')
        ),
        new OA\Property(
            property: DeviceStockColumnConstant::REMARKS,
            type: 'string',
            example: ''
        ),
        new OA\Property(
            property: 'created_at',
            type: 'string',
            format: 'date-time'
        ),
    ],
    xml: new OA\Xml(name: 'DeviceStockShortResource')
)]
class DeviceStockShortResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            DeviceStockColumnConstant::STOCK_TYPE_NAME => $this->resource->getAttribute(DeviceStockColumnConstant::STOCK_TYPE_NAME),
            DeviceStockColumnConstant::STATUS_UPDATED_BY => $this->resource->getAttribute(DeviceStockColumnConstant::STATUS_UPDATED_BY),
            DeviceStockColumnConstant::REMARKS => $this->resource->getAttribute(DeviceStockColumnConstant::REMARKS) ?: '',
            'created_at' => $this->resource->getAttribute('created_at'),
        ];
    }
}
