<?php

namespace Modules\Device\Http\Resources\Device;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceShortResources',
    title: 'Device Short Resource',
    description: 'Device Short Resource',
    properties: [
        new OA\Property(
            property: DeviceColumnConstant::ID,
            type: 'integer',
            example: 1
        ),
        new OA\Property(
            property: DeviceColumnConstant::SERIAL_NUMBER,
            type: 'string',
            example: '123456789'
        ),
    ],
    xml: new OA\Xml(name: 'DeviceShortResources')
)]
class DeviceShortResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            DeviceColumnConstant::ID => $this->resource->getAttribute(DeviceColumnConstant::ID),
            DeviceColumnConstant::SERIAL_NUMBER => $this->resource->getAttribute(DeviceColumnConstant::SERIAL_NUMBER),
        ];
    }
}
