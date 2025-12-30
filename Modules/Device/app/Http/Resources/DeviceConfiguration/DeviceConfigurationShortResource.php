<?php

namespace Modules\Device\Http\Resources\DeviceConfiguration;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DeviceConfigurationShortResource',
    description: 'Short Device Configuration Resource',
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
    ],
    xml: new OA\Xml(name: 'DeviceConfigurationShortResource')
)]
class DeviceConfigurationShortResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            DeviceConfigurationColumnConstant::ID => $this->resource->getAttribute(DeviceConfigurationColumnConstant::ID),
            DeviceConfigurationColumnConstant::NAME => $this->resource->getAttribute(DeviceConfigurationColumnConstant::NAME),
            DeviceConfigurationColumnConstant::TYPE => $this->resource->getAttribute(DeviceConfigurationColumnConstant::TYPE),
        ];
    }
}
