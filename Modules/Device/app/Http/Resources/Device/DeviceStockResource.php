<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceStockResource',
    title: 'Device model',
    description: 'DeviceStockResource',
    properties: [
        new OA\Property(
            property: DeviceStockColumnConstant::DEVICE_ID,
            type: 'integer'
        ),
        new OA\Property(
            property: DeviceStockColumnConstant::STOCK_TYPE_ID,
            type: 'integer'
        ),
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
            type: 'string'
        ),
    ],
    xml: new OA\Xml(name: 'DeviceStockResource')
)]
class DeviceStockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            DeviceStockColumnConstant::ID => $this->resource->getAttribute(DeviceStockColumnConstant::ID),
            DeviceStockColumnConstant::DEVICE_ID => $this->resource->getAttribute(DeviceStockColumnConstant::DEVICE_ID),
            DeviceStockColumnConstant::STOCK_TYPE_ID => $this->resource->getAttribute(DeviceStockColumnConstant::STOCK_TYPE_ID),
            DeviceStockColumnConstant::STOCK_TYPE_NAME => $this->resource->getAttribute(DeviceStockColumnConstant::STOCK_TYPE_NAME),
            DeviceStockColumnConstant::STATUS_UPDATED_BY => $this->resource->getAttribute(DeviceStockColumnConstant::STATUS_UPDATED_BY),
            DeviceStockColumnConstant::REMARKS => $this->resource->getAttribute(DeviceStockColumnConstant::REMARKS),
        ];
    }
}
