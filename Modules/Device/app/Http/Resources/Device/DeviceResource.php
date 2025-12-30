<?php

namespace Modules\Device\Http\Resources\Device;

use App\Http\Resources\Log\LogShortResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Http\Resources\DeviceConfiguration\DeviceConfigurationShortResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'DeviceResource',
    title: 'Device Model',
    description: 'Device Resource',
    properties: [
        new OAA\Property(property: DeviceColumnConstant::ID, type: 'number', example: 1),
        new OAA\Property(property: DeviceColumnConstant::IS_REFURBISHED, type: 'boolean', example: true),
        new OAA\Property(property: DeviceColumnConstant::HAS_TELEMETRY, type: 'boolean', example: true),
        new OAA\Property(property: DeviceColumnConstant::HAS_FLOW_METER, type: 'boolean', example: true),
        new OAA\Property(property: DeviceColumnConstant::VARIANT, type: 'string', example: 'udose-mini'),
        new OAA\Property(property: DeviceColumnConstant::SERIAL_NUMBER, type: 'string', example: 'UD_23-11-1111'),
        new OAA\Property(
            property: DeviceColumnConstant::GATEWAY_MODEM_NUMBER,
            type: 'string',
            example: '07168177SKY9D8C'
        ),
        new OAA\Property(property: DeviceColumnConstant::TELEMETRY, type: 'string', example: 'orbcomm'),
        new OAA\Property(property: 'stock_type_name', type: 'string', example: 'Production'),
        new OAA\Property(property: DeviceColumnConstant::LATITUDE, type: 'string'),
        new OAA\Property(property: DeviceColumnConstant::LONGITUDE, type: 'string'),
        new OAA\Property(property: 'created_at', type: 'string', format: 'date'),
        new OAA\Property(property: 'updated_at', type: 'string', format: 'date'),
        new OAA\Property(property: DeviceColumnConstant::LOCATION_UPDATED_AT, type: 'string', format: 'date'),
        new OAA\Property(property: 'site', ref: '#/components/schemas/SiteShortResource', type: 'object'),
    ],
    xml: new OAA\Xml(name: 'DeviceResources')
)]
class DeviceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            DeviceColumnConstant::ID => $this->resource->getAttribute(DeviceColumnConstant::ID),
            DeviceColumnConstant::SERIAL_NUMBER => $this->resource->getAttribute(DeviceColumnConstant::SERIAL_NUMBER),
            DeviceColumnConstant::GATEWAY_MODEM_NUMBER => $this->resource->getAttribute(DeviceColumnConstant::GATEWAY_MODEM_NUMBER),
            DeviceColumnConstant::TELEMETRY => $this->resource->getAttribute(DeviceColumnConstant::TELEMETRY),
            DeviceColumnConstant::STOCK_TYPE_ID => $this->resource->getAttribute(DeviceColumnConstant::STOCK_TYPE_ID),
            DeviceColumnConstant::LONGITUDE => $this->resource->getAttribute(DeviceColumnConstant::LONGITUDE),
            DeviceColumnConstant::LATITUDE => $this->resource->getAttribute(DeviceColumnConstant::LATITUDE),
            DeviceColumnConstant::LOCATION_UPDATED_AT => $this->resource->getAttribute(DeviceColumnConstant::LOCATION_UPDATED_AT),
            DeviceColumnConstant::IS_REFURBISHED => $this->resource->getAttribute(DeviceColumnConstant::IS_REFURBISHED),
            DeviceColumnConstant::HAS_FLOW_METER => $this->resource->getAttribute(DeviceColumnConstant::HAS_FLOW_METER),
            DeviceColumnConstant::HAS_TELEMETRY => $this->resource->getAttribute(DeviceColumnConstant::HAS_TELEMETRY),
            DeviceColumnConstant::VARIANT => $this->resource->getAttribute(DeviceColumnConstant::VARIANT),
            'created_at' => $this->resource->getAttribute('created_at'),
            'updated_at' => $this->resource->getAttribute('updated_at'),
            'device_configuration' => DeviceConfigurationShortResource::make($this->whenLoaded('deviceConfiguration')),
            'stock_type_name' => $this->whenLoaded('stockType', fn () => $this->stockType->name),
            'stock_type_history' => DeviceStockShortResource::collection($this->whenLoaded('stockTypeHistory')),
            'doser_usage' => DoserUsageResource::make($this->whenLoaded('doserUsage')),
            'tags' => DeviceTagShortResource::collection($this->whenLoaded('tags')),
            'log' => LogShortResource::collection($this->whenLoaded('log')),
            'site' => $this->whenLoaded('site') ? SiteShortResource::make($this->site) : null,
            'udose_ag_installations' => $this->whenLoaded('udoseAgInstallations'),
        ];
    }
}
