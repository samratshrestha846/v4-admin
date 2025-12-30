<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UBotSite;

use App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="UBot Record Hour Short Resource",
 *     title="UBot Record Hour Model",
 *     schema="UBotRecordHourShortResources",
 *
 *     @OA\Xml(
 *         name="UBotRecordHourShortResources"
 *     ),
 *
 *     @OA\Property(property="id", type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::SITE_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::PRESSURE_READING, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::TANK_LEVEL, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::BATTERY_VOLTAGE, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::SOLAR_VOLTAGE, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::RAINFALL, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant::MESSAGE_DATE, type="string"),
 * )
 */
class UBotRecordHourResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            UbotRecordHourColumnConstant::SITE_ID => $this->resource->getAttribute(UbotRecordHourColumnConstant::SITE_ID),
            UbotRecordHourColumnConstant::PRESSURE_READING => $this->resource->getAttribute(UbotRecordHourColumnConstant::PRESSURE_READING),
            UbotRecordHourColumnConstant::TANK_LEVEL => $this->resource->getAttribute(UbotRecordHourColumnConstant::TANK_LEVEL),
            UbotRecordHourColumnConstant::BATTERY_VOLTAGE => $this->resource->getAttribute(UbotRecordHourColumnConstant::BATTERY_VOLTAGE),
            UbotRecordHourColumnConstant::SOLAR_VOLTAGE => $this->resource->getAttribute(UbotRecordHourColumnConstant::SOLAR_VOLTAGE),
            UbotRecordHourColumnConstant::RAINFALL => $this->resource->getAttribute(UbotRecordHourColumnConstant::RAINFALL),
            UbotRecordHourColumnConstant::MESSAGE_DATE => $this->resource->getAttribute(UbotRecordHourColumnConstant::MESSAGE_DATE),
        ];
    }
}
