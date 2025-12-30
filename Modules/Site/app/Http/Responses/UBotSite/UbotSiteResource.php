<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UBotSite;

use App\Http\Resources\Rainfall\RainfallResource;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use Modules\Device\Http\Resources\Device\DeviceStockShortResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="UBot Site Resource",
 *     title="UBot Site Model",
 *     schema="UBotSiteResources",
 *
 *     @OA\Xml(
 *         name="UBotSiteResources"
 *     ),
 *
 *     @OA\Property(property="id", type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::DEVICE_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CUSTOMER_PROPERTY_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::SITE_NUMBER, type="string"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::COMMUNICATED_AT, type="string"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LATITUDE, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LONGITUDE, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_TYPE, type="string"),
 *     @OA\Property (property="device", type="object",ref="#/components/schemas/DeviceShortResources"),
 *     @OA\Property (property="tank_setting", type="object", ref="#/components/schemas/TankSettingResource"),
 *     @OA\Property (property="ubot_record_hours", type="array", items=@OA\Items(type="object",ref="#/components/schemas/UBotRecordHourShortResources")),
 *     @OA\Property (property="rainfalls", type="array", items=@OA\Items(type="object",ref="#/components/schemas/RainfallResource")),
 * )
 */
class UbotSiteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            SiteColumnConstant::NAME => $this->resource->getAttribute(SiteColumnConstant::NAME),
            SiteColumnConstant::DEVICE_ID => $this->resource->getAttribute(SiteColumnConstant::DEVICE_ID),
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(SiteColumnConstant::CUSTOMER_PROPERTY_ID),
            SiteColumnConstant::SITE_NUMBER => $this->resource->getAttribute(SiteColumnConstant::SITE_NUMBER),
            SiteColumnConstant::COMMUNICATED_AT => $this->resource->getAttribute(SiteColumnConstant::COMMUNICATED_AT),
            SiteColumnConstant::LATITUDE => $this->resource->getAttribute(SiteColumnConstant::LATITUDE),
            SiteColumnConstant::LONGITUDE => $this->resource->getAttribute(SiteColumnConstant::LONGITUDE),
            SiteColumnConstant::CREDIT_TYPE => $this->resource->getAttribute(SiteColumnConstant::CREDIT_TYPE),
            'device' => DeviceShortResource::make($this->whenLoaded('device')),
            'tank_setting' => TankSettingResource::make($this->whenLoaded('tankSetting')),
            'latest_ubot_record_hour' => UBotRecordHourResource::make($this->whenLoaded('latestUbotRecordHour')),
            'ubot_record_hours' => UBotRecordHourResource::collection($this->whenLoaded('ubotRecordHours')),
            'customer_property' => $this->whenLoaded('customerProperty'),
            'device_stock_type' => DeviceStockShortResource::make($this->whenLoaded('device')),
            'rainfalls' => RainfallResource::collection($this->whenLoaded('rainfalls')),
        ];
    }
}
