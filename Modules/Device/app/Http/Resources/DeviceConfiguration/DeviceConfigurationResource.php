<?php

namespace Modules\Device\Http\Resources\DeviceConfiguration;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceConfigurationResource',
    title: 'Device Configuration Model',
    description: 'Device Configuration Resource',
    properties: [
        new OA\Property(
            property: DeviceConfigurationColumnConstant::ID,
            type: 'integer',
            format: 'int64'
        ),
        new OA\Property(
            property: DeviceConfigurationColumnConstant::NAME,
            type: 'string'
        ),
        new OA\Property(
            property: DeviceConfigurationColumnConstant::TYPE,
            type: 'string'
        ),
        new OA\Property(
            property: DeviceConfigurationColumnConstant::TAGS,
            type: 'array',
            items: new OA\Items(type: 'string')
        ),
    ],
    xml: new OA\Xml(name: 'DeviceConfigurationResource')
)]
class DeviceConfigurationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            DeviceConfigurationColumnConstant::ID => $this->resource->getAttribute(DeviceConfigurationColumnConstant::ID),
            DeviceConfigurationColumnConstant::NAME => $this->resource->getAttribute(DeviceConfigurationColumnConstant::NAME),
            DeviceConfigurationColumnConstant::TYPE => $this->resource->getAttribute(DeviceConfigurationColumnConstant::TYPE),
            DeviceConfigurationColumnConstant::TAGS => $this->resource->getAttribute(DeviceConfigurationColumnConstant::TAGS),
            DeviceConfigurationColumnConstant::VARIANTS => $this->resource->getAttribute(DeviceConfigurationColumnConstant::VARIANTS),
        ];
    }
}
